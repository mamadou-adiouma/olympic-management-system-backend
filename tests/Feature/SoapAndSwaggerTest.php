<?php

namespace Tests\Feature;

use App\Models\Athlete;
use App\Models\Discipline;
use App\Models\Epreuve;
use App\Models\Resultat;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SoapAndSwaggerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_swagger_documentation_is_available(): void
    {
        $response = $this->get('/api/documentation');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
    }

    public function test_soap_wsdl_is_generated(): void
    {
        $response = $this->get('/soap?wsdl');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $this->assertStringContainsString('definitions', strtolower($response->getContent()));
    }

    public function test_soap_service_returns_athlete_history(): void
    {
        $discipline = Discipline::create([
            'code' => 'ATK',
            'nom' => 'Athlétisme',
            'description' => 'Discipline de vitesse',
            'categorie' => 'Course',
            'lieu' => 'Stade national',
            'statut' => 'Active',
        ]);

        $athlete = Athlete::create([
            'code' => 'ATH-1001',
            'nom' => 'Diop',
            'prenom' => 'Amath',
            'sexe' => 'H',
            'date_naissance' => '2005-06-15',
            'iso_pays' => 'SN',
            'nationalite' => 'Sénégalaise',
            'continent' => 'Afrique',
            'discipline_id' => $discipline->id,
            'taille' => 182,
            'poids' => 74,
        ]);

        $epreuve = Epreuve::create([
            'code' => 'EPR-001',
            'nom' => '100m',
            'discipline_id' => $discipline->id,
            'sexe' => 'H',
            'date_epreuve' => '2026-09-12',
            'heure_epreuve' => '10:00:00',
            'lieu' => 'Stade national',
            'nb_inscrits' => 10,
            'statut' => 'Terminé',
        ]);

        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $epreuve->id,
            'athlete_id' => $athlete->id,
            'rang' => 1,
            'performance' => '9.80s',
            'medaille' => 'OR',
            'est_record_mondial' => false,
            'est_record_olympique' => false,
        ]);

        $payload = <<<'SOAP'
<?xml version="1.0" encoding="UTF-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
        <getAthleteHistory xmlns="http://tempuri.org/">
            <codeAthlete>ATH-1001</codeAthlete>
        </getAthleteHistory>
    </soap:Body>
</soap:Envelope>
SOAP;

        $response = $this->call('POST', '/soap', [], [], [], ['CONTENT_TYPE' => 'text/xml; charset=UTF-8'], $payload);

        $response->assertStatus(200);
        $this->assertStringContainsString('ATH-1001', $response->getContent());
        $this->assertStringContainsString('Amath Diop', $response->getContent());
    }
}
