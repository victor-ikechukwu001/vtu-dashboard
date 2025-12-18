<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VTPassService
{
    protected $username;
    protected $password;
    protected $mode;

    public function __construct()
    {
        $this->username = config('vtpass.username');
        $this->password = config('vtpass.password');
        $this->mode = config('vtpass.mode') === 'live'
            ? 'https://vtpass.com/api'
            : 'https://sandbox.vtpass.com/api';
    }

    // Get data plans for all networks
    public function getAllDataPlans()
    {
        $networks = ['mtn', 'glo', 'etisalat', 'airtel'];
        $allPlans = [];

        foreach ($networks as $network) {
            $response = Http::post("{$this->mode}/service-variations", [
                'serviceID' => $network . '-data',
                'username' => $this->username,
                'password' => $this->password,
            ]);

            if ($response->successful() && isset($response['content']['variations'])) {
                foreach ($response['content']['variations'] as $variation) {
                    $variation['network_id'] = $network;
                    $allPlans[] = $variation;
                }
            }
        }

        return $allPlans;
    }

    // Buy data
    public function buyData($network, $variationCode, $phone)
    {
        $response = Http::post("{$this->mode}/pay", [
            'request_id' => uniqid(),
            'serviceID' => $network . '-data',
            'billersCode' => $phone,
            'variation_code' => $variationCode,
            'phone' => $phone,
            'username' => $this->username,
            'password' => $this->password,
        ]);

        return $response->json();
    }
}
