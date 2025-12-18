<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Airtime;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Emmadedayo\VtPass\Facades\VTPass;

class AirtimeController extends Controller
{
    public function index()
    {
        $airtimes = Airtime::where('user_id', auth()->id())->latest()->get();
        return view('airtimes.index', compact('airtimes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'network' => 'required|string',
            'phone' => 'required|string|max:15',
            'amount' => 'required|numeric|min:50',
        ]);

        $user = auth()->user();
        $amount = $request->amount;
        $wallet = $user->wallet;

        if (!$wallet || $wallet->balance < $amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        $serviceID = strtolower($request->network) . '-airtime';
        $requestID = uniqid('airtime_');

        DB::beginTransaction();

        try {
            // Call VTPass API
            $response = VTPass::purchase([
                'request_id' => $requestID,
                'serviceID' => $serviceID,
                'billersCode' => $request->phone,
                'variation_code' => '',
                'amount' => $amount,
                'phone' => $request->phone,
            ]);

            if (!isset($response['code']) || $response['code'] !== '000') {
                throw new \Exception($response['response_description'] ?? 'Failed to purchase airtime.');
            }

            // Deduct wallet
            $wallet->debit($amount, "Airtime purchase to {$request->phone}");

            // Save transaction
            Airtime::create([
                'user_id' => $user->id,
                'network' => strtoupper($request->network),
                'phone' => $request->phone,
                'amount' => $amount,
            ]);

            DB::commit();

            return redirect()->route('airtimes.index')->with('success', 'Airtime purchased successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
