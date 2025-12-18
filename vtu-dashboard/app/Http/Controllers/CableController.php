<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cable;
use Emmadedayo\VtPass\Facades\VTPass;
use Illuminate\Support\Facades\Log;

class CableController extends Controller
{
    public function index()
    {
        $cables = Cable::where('user_id', auth()->id())->latest()->get();

        $networks = ['dstv', 'gotv', 'startimes'];
        $packages = [];

        foreach ($networks as $net) {
            $resp = VTPass::variations(['serviceID' => $net]);
            Log::debug("Cable variations for {$net}", (array) $resp);

            if (isset($resp['content']['variations']) && is_array($resp['content']['variations'])) {
                foreach ($resp['content']['variations'] as $pkg) {
                    $pkg['provider'] = $net;
                    $packages[] = $pkg;
                }
            }
        }

        return view('cables.index', compact('cables', 'packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider'       => 'required|string',
            'variation_code' => 'required|string',
            'smartcard_no'   => 'required|string|max:20',
            'amount'         => 'required|numeric',
        ]);

        $resp = VTPass::purchaseCable([
            'request_id'     => uniqid('vt_', true),
            'serviceID'      => $request->provider,
            'billersCode'    => $request->smartcard_no,
            'variation_code' => $request->variation_code,
            'amount'         => $request->amount,
            'phone'          => auth()->user()->phone ?? '',
        ]);
        Log::debug("Cable purchase response", (array) $resp);

        if (isset($resp['code']) && $resp['code'] === '000') {
            Cable::create([
                'user_id'      => auth()->id(),
                'provider'     => strtoupper($request->provider),
                'smartcard_no' => $request->smartcard_no,
                'package'      => $request->variation_code,
                'amount'       => $request->amount,
            ]);
            return redirect()->route('cables.index')->with('success', 'Cable TV subscribed successfully!');
        }

        return back()->with('error', $resp['response_description'] ?? 'Subscription failed.');
    }
}
