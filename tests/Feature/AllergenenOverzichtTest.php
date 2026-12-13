<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\JaminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllergenenOverzichtTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JaminSeeder::class);
        $this->manager = User::factory()->create(['role' => 'Manager']);
    }

    public function test_manager_homepage_links_to_the_allergen_overview(): void
    {
        $response = $this->actingAs($this->manager)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Overzicht Allergenen');
        $response->assertSee(route('allergenen.index'));
        $this->assertSame(
            3,
            substr_count((string) $response->getContent(), 'href="'.route('allergenen.index').'"')
        );
    }

    public function test_overview_lists_allergen_products_alphabetically_with_four_per_page(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.index'));

        $response->assertOk();
        $response->assertSee('Drop Ninja&#039;s', false);
        $response->assertSee('Pagina 1 van 2');
        $response->assertDontSee('Schoolkrijt');
        $this->assertCount(4, $response->viewData('producten'));
        $this->assertSame(
            ["Drop Ninja's", 'Honingdrop', 'Kruis Drop', 'Mintnopjes'],
            $response->viewData('producten')->getCollection()->pluck('ProductNaam')->all()
        );

        $secondPage = $this->get(route('allergenen.index', ['page' => 2]));

        $secondPage->assertSee('Turtles');
        $this->assertCount(4, $secondPage->viewData('producten'));
        $this->assertSame(
            ['Turtles', 'Winegums', 'Zoute Rijen', 'Zoute Ruitjes'],
            $secondPage->viewData('producten')->getCollection()->pluck('ProductNaam')->all()
        );
    }

    public function test_lactose_filter_returns_only_matching_products(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.index', ['allergeen_id' => 4]));

        $response->assertOk();
        $response->assertSee('Lactose');
        $response->assertSee('Dit product bevat lactose');
        $response->assertSee('Honingdrop');
        $response->assertSee('Kruis Drop');
        $response->assertSee('Zoute Ruitjes');
        $response->assertDontSee('Mintnopjes');
        $response->assertSee(route('allergenen.leverancier', [
            'leverancierId' => 5,
            'allergeen_id' => 4,
        ]));
        $this->assertCount(3, $response->viewData('producten'));
    }

    public function test_soja_filter_lists_drop_ninjas_and_four_products_at_most(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.index', ['allergeen_id' => 5]));

        $response->assertOk();
        $response->assertSee('Drop Ninja&#039;s', false);
        $response->assertSee('Turtles');
        $response->assertSee('Zoute Rijen');
        $response->assertSee('Zoute Ruitjes');
        $response->assertSee(route('allergenen.leverancier', [
            'leverancierId' => 7,
            'allergeen_id' => 5,
        ]));
        $this->assertCount(4, $response->viewData('producten'));
    }

    public function test_kruis_drop_supplier_details_include_the_address(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.leverancier', [
            'leverancierId' => 5,
            'allergeen_id' => 4,
        ]));

        $response->assertOk();
        $response->assertSee('Overzicht leverancier gegevens');
        $response->assertSee('De Bron');
        $response->assertSee('Remco Veenstra');
        $response->assertSee('06-34291234');
        $response->assertSee('Lunteren');
        $response->assertSee('Leon van Bonstraat');
        $response->assertSee('213');
        $response->assertSee(route('allergenen.index', ['allergeen_id' => 4]));
    }

    public function test_drop_ninjas_supplier_details_explain_that_no_address_is_known(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.leverancier', 7));

        $response->assertOk();
        $response->assertSee('Hom Ken Food');
        $response->assertSee('Hom Ken');
        $response->assertSee('06-23458477');
        $response->assertSee('Er zijn geen adresgegevens bekend');
    }

    public function test_invalid_allergen_filter_is_rejected(): void
    {
        $response = $this->actingAs($this->manager)->get(route('allergenen.index', ['allergeen_id' => 999]));

        $response->assertSessionHasErrors('allergeen_id');
    }

    public function test_allergen_overview_requires_authentication(): void
    {
        $response = $this->get(route('allergenen.index'));

        $response->assertRedirect(route('login'));
    }
}
