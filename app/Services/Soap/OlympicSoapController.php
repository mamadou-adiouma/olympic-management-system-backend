<?php

namespace App\Services\Soap;

use App\Http\Controllers\Controller;
use App\Services\OlympicSoapService;

class OlympicSoapController extends Controller
{
    public function handle()
    {
        $options = ['uri' => 'http://localhost:8000/soap'];
        $server = new \SoapServer(null, $options);
        $server->setClass(OlympicSoapService::class);

        ob_start();
        $server->handle();
        $response = ob_get_clean();

        return response($response, 200)->header('Content-Type', 'text/xml');
    }
}
