<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Data;
use Illuminate\Support\Facades\DB;
use App\Models\Wallet;
use Emmadedayo\VtPass\Facades\VTPass;

class DataController extends Controller
{
    public function index()
    {
        $data = Data::where('user_id', auth()->id())->latest()->get();

        $networks = ['mtn', 'glo', 'airtel', 'etisalat'];
        $plans = [];

        foreach ($networks as $network) {
            $response = VTPass::variations(['serviceID' => "{$network}-data"]);
            if (isset($response['content']['variations'])) {
                foreach ($response['content']['variations'] as $variation) {
                    $variation['network_id'] = $network;
                    $plans[] = $variation;
                }
            }
        }

        return view('data.index', compact('data', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'network' => 'required|string',
            'variation_code' => 'required|string',
            'phone' => 'required|string|max:15',
            'amount' => 'required|numeric',
        ]);

        $user = auth()->user();
        $amount = $request->amount;
        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        DB::beginTransaction();

        try {
            $response = VTPass::purchaseData([
                'request_id' => uniqid('data_', true),
                'serviceID' => $request->network . '-data',
                'billersCode' => $request->phone,
                'variation_code' => $request->variation_code,
                'amount' => $amount,
                'phone' => $request->phone,
            ]);

            if (!isset($response['code']) || $response['code'] !== '000') {
                throw new \Exception($response['response_description'] ?? 'Data purchase failed.');
            }

            // Debit user wallet
            $wallet->debit($amount, "Data purchase for {$request->phone}");

            // Save record
            Data::create([
                'user_id' => $user->id,
                'network' => strtoupper($request->network),
                'data_plan' => $request->variation_code,
                'phone' => $request->phone,
                'amount' => $amount,
            ]);

            DB::commit();

            return redirect()->route('data.index')->with('success', 'Data purchased successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
