<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HusmodataService
{
    protected $token;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = env('HUSMO_TOKEN');
        $this->baseUrl = env('HUSMO_BASE_URL');
    }

    protected function headers()
    {
        return [
            'Authorization' => 'Token ' . $this->token,
            'Accept' => 'application/json',
        ];
    }

    public function getDataPlans()
{
    return Http::withHeaders($this->headers())
        ->get("{$this->baseUrl}/data/variations") // confirm this path is correct
        ->json()['data'] ?? [];
}


    public function buyData($data_id, $phone)
    {
        return Http::withHeaders($this->headers())->post("{$this->baseUrl}/data", [
            'network' => $data_id,
            'mobile_number' => $phone,
        ])->json();
    }

    public function buyAirtime($network, $phone, $amount)
    {
        return Http::withHeaders($this->headers())->post("{$this->baseUrl}/airtime", [
            'network' => $network,
            'mobile_number' => $phone,
            'amount' => $amount,
        ])->json();
    }

    public function payElectricity($disco, $meter, $type, $amount, $phone)
    {
        return Http::withHeaders($this->headers())->post("{$this->baseUrl}/electricity", [
            'disco_name' => $disco,
            'meter_number' => $meter,
            'meter_type' => $type,
            'amount' => $amount,
            'phone' => $phone,
        ])->json();
    }

    public function payCable($provider, $smartcard, $plan)
    {
        return Http::withHeaders($this->headers())->post("{$this->baseUrl}/cable", [
            'cable_network' => $provider,
            'smartcard_number' => $smartcard,
            'package' => $plan,
        ])->json();
    }
}
