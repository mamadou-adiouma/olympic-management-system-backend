<?php

namespace App\Http\Controllers;

use App\Services\SoapService;
use Illuminate\Http\Request;

class SoapTestController extends Controller
{
    protected $soapService;

    public function __construct(SoapService $soapService)
    {
        $this->soapService = $soapService;
    }

    public function test()
    {
        try {
            $result = $this->soapService->call('GetUserInfo', ['id' => 123]);

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'last_request' => $this->soapService->getLastRequest(),
                'last_response' => $this->soapService->getLastResponse(),
            ], 500);
        }
    }
}
