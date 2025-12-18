<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Electricity;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Emmadedayo\VtPass\Facades\VTPass;

class ElectricityController extends Controller
{
    public function index()
    {
        $electricities = Electricity::where('user_id', auth()->id())->latest()->get();

        $discos = [
            'ikeja-electric' => 'Ikeja Electric',
            'eko-electric' => 'Eko Electric',
            'abuja-electric' => 'Abuja Electric',
            'ibadan-electric' => 'Ibadan Electric',
            'portharcourt-electric' => 'Port Harcourt Electric',
        ];

        return view('electricities.index', compact('electricities', 'discos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'disco' => 'required|string',
            'meter_no' => 'required|string|max:20',
            'amount' => 'required|numeric|min:100',
            'meter_type' => 'required|in:prepaid,postpaid',
        ]);

        $user = auth()->user();
        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $request->amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        DB::beginTransaction();

        try {
            // Step 1: Verify meter number
            $verify = VTPass::verify([
                'billersCode' => $request->meter_no,
                'serviceID' => $request->disco,
                'type' => $request->meter_type,
            ]);

            if (!isset($verify['content']['Customer_Name'])) {
                throw new \Exception('Meter verification failed: ' . ($verify['response_description'] ?? 'Unknown error'));
            }

            // Step 2: Pay bill
            $response = VTPass::pay([
                'request_id' => uniqid('elec_', true),
                'serviceID' => $request->disco,
                'billersCode' => $request->meter_no,
                'variation_code' => $request->meter_type,
                'amount' => $request->amount,
                'phone' => $user->phone ?? '08000000000',
            ]);

            if (!isset($response['code']) || $response['code'] !== '000') {
                throw new \Exception($response['response_description'] ?? 'Electricity payment failed');
            }

            // Step 3: Debit wallet
            $wallet->debit($request->amount, "Electricity bill for {$request->meter_no}");

            // Step 4: Save transaction
            Electricity::create([
                'user_id' => $user->id,
                'disco' => $request->disco,
                'meter_no' => $request->meter_no,
                'amount' => $request->amount,
                'meter_type' => $request->meter_type,
            ]);

            DB::commit();

            return redirect()->route('electricities.index')->with('success', 'Electricity bill paid successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
