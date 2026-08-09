<?php

namespace App\Services;

use SoapClient;
use SoapFault;

class SoapService
{
    protected $client;
    protected $wsdlUrl;

    public function __construct()
    {
        $this->wsdlUrl = 'http://votre-api-soap.com/service?wsdl';

        $options = [
            'trace' => 1,         
            'exceptions' => true,  
            'connection_timeout' => 10,
            // 'location' => 'http://votre-api-soap.com/service', 
        ];

        try {
            $this->client = new SoapClient($this->wsdlUrl, $options);
        } catch (SoapFault $e) {
            throw new \Exception("Erreur SOAP : " . $e->getMessage());
        }
    }

    /**
     * Appelle une méthode du service SOAP
     * @param string $methodName Nom de la méthode à appeler
     * @param array $params Les paramètres de la méthode
     * @return mixed
     */
    public function call(string $methodName, array $params = [])
    {
        try {
            $result = $this->client->__soapCall($methodName, [$params]);
            return $result;
        } catch (SoapFault $e) {
            throw new \Exception("Erreur SOAP (Méthode $methodName) : " . $e->getMessage());
        }
    }

    public function getLastRequest()
    {
        return $this->client->__getLastRequest();
    }

    public function getLastResponse()
    {
        return $this->client->__getLastResponse();
    }
}
