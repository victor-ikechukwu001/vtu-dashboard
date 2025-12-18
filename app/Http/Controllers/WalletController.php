<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Create wallet if not exists
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        return view('wallet.index', compact('wallet'));
    }

    // Manual wallet funding (testing only)
    public function fund(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'description' => 'nullable|string'
        ]);

        $wallet = auth()->user()->wallet;

        if (!$wallet) {
            $wallet = auth()->user()->wallet()->create(['balance' => 0]);
        }

        $wallet->credit($request->amount, $request->description ?? 'Manual funding');

        return back()->with('success', 'Wallet funded successfully!');
    }

    // Fund wallet via Paystack
    public function fundWithPaystack(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $reference = 'wallet_' . uniqid();
        $amount = $request->amount * 100; // Paystack uses Kobo

        // Save in session
        session([
            'paystack_reference' => $reference,
            'wallet_fund_amount' => $request->amount,
        ]);

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post(env('PAYSTACK_PAYMENT_URL') . '/transaction/initialize', [
                'email' => auth()->user()->email,
                'amount' => $amount,
                'reference' => $reference,
                'callback_url' => route('wallet.callback'),
            ]);

        if ($response->failed() || !$response->json('status')) {
            return back()->with('error', 'Failed to connect to Paystack.');
        }

        return redirect($response->json('data.authorization_url'));
    }

    // Handle Paystack Callback
    public function handleCallback(Request $request)
    {
        $reference = $request->query('reference');
        $amount = session('wallet_fund_amount');

        if (!$reference || !$amount) {
            return redirect()->route('wallet.index')->with('error', 'Invalid callback request.');
        }

        $verify = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get(env('PAYSTACK_PAYMENT_URL') . "/transaction/verify/{$reference}");

        if ($verify->failed() || $verify['data']['status'] !== 'success') {
            return redirect()->route('wallet.index')->with('error', 'Payment verification failed.');
        }

        $wallet = auth()->user()->wallet;
        if (!$wallet) {
            $wallet = auth()->user()->wallet()->create(['balance' => 0]);
        }

        $wallet->credit($amount, 'Wallet funded via Paystack');

        session()->forget(['paystack_reference', 'wallet_fund_amount']);

        return redirect()->route('wallet.index')->with('success', 'Wallet funded successfully!');
    }
}
