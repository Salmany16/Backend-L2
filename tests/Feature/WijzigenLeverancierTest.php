<?php

namespace Tests\Feature;

use App\Models\Leverancier;
use App\Models\User;
use Database\Seeders\JaminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WijzigenLeverancierTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JaminSeeder::class);

        $this->manager = User::firstOrCreate(
            ['email' => 'manager@jamin.nl'],
            [
                'name' => 'Manager',
                'role' => 'Manager',
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]
        );
    }

    /**
     * Wireframe-01: Manager homepage bevat link 'Wijzigen Leveranciers'.
     */
    public function test_manager_homepage_contains_link_to_wijzigen_leveranciers(): void
    {
        $response = $this->actingAs($this->manager)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Overzicht Magazijn Jamin');
        $response->assertSee(route('magazijn.index'));
        $response->assertSee('Overzicht Leveranciers');
        $response->assertSee(route('leverancier.index'));
        $response->assertSee('Wijzigen Leveranciers');
        $response->assertSee(route('leverancier.wijzigen.index'));
        $this->assertSame(3, substr_count($response->getContent(), 'Wijzigen Leveranciers'));
        $this->assertSame(4, substr_count($response->getContent(), 'bg-blue-600 hover:bg-blue-700'));
    }

    /**
     * Wireframe-02: Overzicht toont maximaal vier leveranciers per pagina.
     */
    public function test_wireframe_02_overzicht_leveranciers_uses_four_record_pages(): void
    {
        $response = $this->actingAs($this->manager)->get(route('leverancier.wijzigen.index'));

        $response->assertStatus(200);
        $response->assertSee('Overzicht Leveranciers');
        $response->assertSee('Astra Sweets');
        $response->assertSee('Venco');
        $response->assertSee('Basset');
        $response->assertDontSee('De Bron');
        $response->assertSee('✏️');
        $response->assertSee('Pagina 1 van 2');
        $this->assertCount(4, $response->viewData('leveranciers'));
        $this->assertSame(7, $response->viewData('leveranciers')->total());

        $secondPage = $this->get(route('leverancier.wijzigen.index', ['page' => 2]));

        $secondPage->assertSee('De Bron');
        $secondPage->assertSee('Quality Street');
        $secondPage->assertSee('Hom Ken Food');
        $this->assertCount(3, $secondPage->viewData('leveranciers'));
    }

    /**
     * Wireframe-03: Detailscherm van Astra Sweets toont alle gegevens inclusief adres.
     */
    public function test_wireframe_03_leverancier_details_shows_supplier_and_contact_info(): void
    {
        $astraSweetsId = 2;
        $response = $this->actingAs($this->manager)->get(route('leverancier.details', $astraSweetsId));

        $response->assertStatus(200);
        $response->assertSee('Leverancier Details');
        $response->assertSee('Astra Sweets');
        $response->assertSee('Jasper del Monte');
        $response->assertSee('L1029284315');
        $response->assertSee('Wijzig');
    }

    /**
     * User Story 01 - Scenario 01: Wijzigen van Mobiel en Straatnaam slaat op en toont melding.
     */
    public function test_scenario_01_wijzigen_mobiel_en_straatnaam_success(): void
    {
        $astraSweetsId = 2;

        // 1. Open Wireframe-04
        $formResponse = $this->actingAs($this->manager)->get(route('leverancier.edit', $astraSweetsId));
        $formResponse->assertStatus(200);
        $formResponse->assertSee('Wijzig Leveranciergegevens');
        $formResponse->assertSee('sm:grid-cols-[12rem_minmax(0,1fr)]', false);

        // 2. Wijzig Mobiel in 06-39398825 en Straatnaam in Den Dolderlaan
        $postData = [
            'naam' => 'Astra Sweets',
            'contactpersoon' => 'Jasper del Monte',
            'leveranciernummer' => 'L1029284315',
            'mobiel' => '06-39398825',
            'straatnaam' => 'Den Dolderlaan',
            'huisnummer' => 2,
            'postcode' => '1067RC',
            'stad' => 'Utrecht',
        ];

        $updateResponse = $this->actingAs($this->manager)->post(route('leverancier.update', $astraSweetsId), $postData);

        // 3. Verwachte melding en redirect na 3 seconden
        $updateResponse->assertStatus(200);
        $updateResponse->assertSee('De wijzigingen zijn doorgevoerd');
        $updateResponse->assertSee('bg-green-100 border border-green-400 text-green-700', false);
        $updateResponse->assertSee('content="3; url='.route('leverancier.details', $astraSweetsId).'"', false);

        // 4. Controleer via Stored Procedure dat de gegevens daadwerkelijk zijn bijgewerkt in de database
        $bijgewerkt = Leverancier::getDetailsEnAdres($astraSweetsId);
        $this->assertEquals('06-39398825', $bijgewerkt->Mobiel);
        $this->assertEquals('Den Dolderlaan', $bijgewerkt->Straatnaam);
    }

    /**
     * User Story 01 - Scenario 02: Een mobiel nummer dat Astra Sweets al gebruikt, wordt geweigerd.
     */
    public function test_scenario_02_de_bron_mobile_conflict_shows_technical_error_and_keeps_data_unchanged(): void
    {
        $astraSweetsId = 2;
        $deBronId = 5;
        $astra = Leverancier::getDetailsEnAdres($astraSweetsId);
        $deBronBefore = Leverancier::getDetailsEnAdres($deBronId);

        Leverancier::updateEnContact(
            $astraSweetsId,
            $astra->Naam,
            $astra->ContactPersoon,
            $astra->LeverancierNummer,
            '06-39398825',
            $astra->Straatnaam,
            (int) $astra->Huisnummer,
            $astra->Postcode,
            $astra->Stad
        );

        $postData = [
            'naam' => $deBronBefore->Naam,
            'contactpersoon' => $deBronBefore->ContactPersoon,
            'leveranciernummer' => $deBronBefore->LeverancierNummer,
            'mobiel' => '06-39398825',
            'straatnaam' => $deBronBefore->Straatnaam,
            'huisnummer' => $deBronBefore->Huisnummer,
            'postcode' => $deBronBefore->Postcode,
            'stad' => $deBronBefore->Stad,
        ];

        $response = $this->actingAs($this->manager)->post(route('leverancier.update', $deBronId), $postData);

        $response->assertRedirect(route('leverancier.edit', $deBronId));

        $formResponse = $this->get(route('leverancier.edit', $deBronId));
        $formResponse->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        $formResponse->assertSee('bg-red-100 border border-red-400 text-red-700', false);
        $formResponse->assertSee('content="3; url='.route('leverancier.details', $deBronId).'"', false);

        $deBronAfter = Leverancier::getDetailsEnAdres($deBronId);
        $this->assertSame($deBronBefore->Mobiel, $deBronAfter->Mobiel);
        $this->assertSame($deBronBefore->Straatnaam, $deBronAfter->Straatnaam);
    }

    public function test_update_validation_errors_are_shown_for_missing_required_fields(): void
    {
        $response = $this->actingAs($this->manager)->post(route('leverancier.update', 2), [
            'naam' => '',
            'contactpersoon' => '',
            'leveranciernummer' => 'L1029284315',
            'mobiel' => '',
            'straatnaam' => '',
            'huisnummer' => 'geen_getal',
            'postcode' => '',
            'stad' => '',
        ]);

        $response->assertSessionHasErrors(['naam', 'contactpersoon', 'mobiel', 'straatnaam', 'huisnummer', 'postcode', 'stad']);
    }
}
