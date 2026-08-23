<?php

namespace App\Http\Controllers;

use App\Services\OlympicSoapService;
use Illuminate\Http\Request;

class SoapController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('GET') || $request->query('wsdl')) {
            return $this->wsdl();
        }

        $server = new \SoapServer(null, ['uri' => url('/soap')]);
        $server->setClass(OlympicSoapService::class);

        ob_start();
        $server->handle();
        $response = ob_get_clean();

        return response((string) $response, 200, [
            'Content-Type' => 'text/xml; charset=UTF-8',
        ]);
    }

    public function wsdl()
    {
        $endpoint = url('/soap');
       $namespace = 'http://www.olympic-management-system.com/wsdl';

       $wsdl = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<wsdl:definitions
   name="OlympicManagementService"
   targetNamespace="{$namespace}"
   xmlns:tns="{$namespace}"
   xmlns:soap="http://schemas.xmlsoap.org/wsdl/soap/"
   xmlns:wsdl="http://schemas.xmlsoap.org/wsdl/"
   xmlns:xsd="http://www.w3.org/2001/XMLSchema">

   <wsdl:types>
       <xsd:schema targetNamespace="{$namespace}">
           <xsd:element name="GetAthleteHistoryRequest">
               <xsd:complexType>
                   <xsd:sequence>
                       <xsd:element name="codeAthlete" type="xsd:string"/>
                   </xsd:sequence>
               </xsd:complexType>
           </xsd:element>

           <xsd:element name="Performance">
               <xsd:complexType>
                   <xsd:sequence>
                       <xsd:element name="epreuve" type="xsd:string" minOccurs="0"/>
                       <xsd:element name="rang" type="xsd:int" minOccurs="0"/>
                       <xsd:element name="performance" type="xsd:string" minOccurs="0"/>
                       <xsd:element name="medaille" type="xsd:string" minOccurs="0"/>
                   </xsd:sequence>
               </xsd:complexType>
           </xsd:element>

           <xsd:element name="PerformanceList">
               <xsd:complexType>
                   <xsd:sequence>
                       <xsd:element ref="tns:Performance" minOccurs="0" maxOccurs="unbounded"/>
                   </xsd:sequence>
               </xsd:complexType>
           </xsd:element>

           <xsd:element name="AthleteHistory">
               <xsd:complexType>
                   <xsd:sequence>
                       <xsd:element name="code" type="xsd:string" minOccurs="0"/>
                       <xsd:element name="nom_complet" type="xsd:string" minOccurs="0"/>
                       <xsd:element name="pays" type="xsd:string" minOccurs="0"/>
                       <xsd:element ref="tns:Performance" minOccurs="0" maxOccurs="unbounded"/>
                       <xsd:element name="error" type="xsd:string" minOccurs="0"/>
                   </xsd:sequence>
               </xsd:complexType>
           </xsd:element>

           <xsd:element name="GetAthleteHistoryResponse">
               <xsd:complexType>
                   <xsd:sequence>
                       <xsd:element ref="tns:AthleteHistory" minOccurs="0"/>
                   </xsd:sequence>
               </xsd:complexType>
           </xsd:element>
       </xsd:schema>
   </wsdl:types>

   <wsdl:message name="GetAthleteHistoryRequestMessage">
       <wsdl:part name="parameters" element="tns:GetAthleteHistoryRequest"/>
   </wsdl:message>

   <wsdl:message name="GetAthleteHistoryResponseMessage">
       <wsdl:part name="parameters" element="tns:GetAthleteHistoryResponse"/>
   </wsdl:message>

   <wsdl:portType name="OlympicManagementPortType">
       <wsdl:operation name="getAthleteHistory">
           <wsdl:input message="tns:GetAthleteHistoryRequestMessage"/>
           <wsdl:output message="tns:GetAthleteHistoryResponseMessage"/>
       </wsdl:operation>
   </wsdl:portType>

   <wsdl:binding name="OlympicManagementBinding" type="tns:OlympicManagementPortType">
       <soap:binding style="document" transport="http://schemas.xmlsoap.org/soap/http"/>
       <wsdl:operation name="getAthleteHistory">
           <soap:operation soapAction="{$namespace}/getAthleteHistory"/>
           <wsdl:input>
               <soap:body use="literal"/>
           </wsdl:input>
           <wsdl:output>
               <soap:body use="literal"/>
           </wsdl:output>
       </wsdl:operation>
   </wsdl:binding>

   <wsdl:service name="OlympicManagementService">
       <wsdl:port name="OlympicManagementPort" binding="tns:OlympicManagementBinding">
           <soap:address location="{$endpoint}"/>
       </wsdl:port>
   </wsdl:service>
</wsdl:definitions>
XML;

       return response($wsdl, 200, [
           'Content-Type' => 'text/xml; charset=UTF-8',
       ]);
   }
}
