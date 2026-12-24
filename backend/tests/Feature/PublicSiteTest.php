<?php

namespace Tests\Feature;

use App\Enums\ToolStatus;
use App\Models\Category;
use App\Models\Tool;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ToolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([CategorySeeder::class, ToolSeeder::class]);
    }

    public function test_home_page_renders_featured_tools_and_categories(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Herramientas destacadas')
            ->assertSee('Calculadora de porcentajes')
            ->assertSee('Unir PDF')
            ->assertSee('Matemáticas')
            ->assertSee('Encuentra lo que necesitas');
    }

    public function test_catalog_lists_only_visible_tools(): void
    {
        $draft = Tool::factory()->create([
            'name' => 'Herramienta secreta',
            'slug' => 'herramienta-secreta',
        ]);

        $this->get('/herramientas')
            ->assertOk()
            ->assertSee('Calculadora de porcentajes')
            ->assertDontSee($draft->name);
    }

    public function test_catalog_search_matches_name_description_and_keywords(): void
    {
        $this->get('/herramientas?q=porcentaje')
            ->assertOk()
            ->assertSee('Calculadora de porcentajes')
            ->assertDontSee('Conversor de unidades');

        $this->get('/herramientas?q=descuento')
            ->assertOk()
            ->assertSee('Calculadora de porcentajes');

        $this->get('/herramientas?q=json')
            ->assertOk()
            ->assertSee('Formateador JSON');

        $this->get('/herramientas?q=calculadora')
            ->assertOk()
            ->assertSee('Calculadora científica')
            ->assertSee('Calculadora');
    }

    public function test_category_page_filters_tools_and_inactive_categories_return_not_found(): void
    {
        $this->get('/categorias/matematicas')
            ->assertOk()
            ->assertSee('Calculadora de porcentajes')
            ->assertDontSee('Conversor de unidades');

        $inactive = Category::factory()->inactive()->create(['name' => 'Categoría oculta']);

        $this->get('/categorias/'.$inactive->slug)->assertNotFound();
    }

    public function test_all_published_tool_pages_render(): void
    {
        foreach (Tool::query()->visible()->get() as $tool) {
            $this->get('/herramientas/'.$tool->slug)
                ->assertOk()
                ->assertSee($tool->name);
        }
    }

    public function test_draft_tools_return_not_found(): void
    {
        $draft = Tool::factory()->create([
            'name' => 'Herramienta en borrador',
            'slug' => 'herramienta-en-borrador',
            'status' => ToolStatus::Draft,
        ]);

        $this->get('/herramientas/'.$draft->slug)->assertNotFound();
    }

    public function test_tool_detail_has_seo_metadata_structured_data_and_sanitized_content(): void
    {
        $tool = Tool::query()->where('slug', 'calculadora-de-porcentajes')->firstOrFail();
        $tool->update([
            'description' => '<p>Descripción segura</p><script>alert("xss")</script>',
        ]);

        $this->get('/herramientas/'.$tool->slug)
            ->assertOk()
            ->assertSee('Descripción segura')
            ->assertDontSee('alert("xss")', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('WebApplication', false)
            ->assertSee('BreadcrumbList', false);
    }

    public function test_interest_calculator_page_has_seo_metadata_and_breadcrumbs(): void
    {
        $this->get('/herramientas/calculadora-de-interes')
            ->assertOk()
            ->assertSee('Calculadora de interés')
            ->assertSee('Finanzas')
            ->assertSee('Calculadora de interés simple y compuesto online')
            ->assertSee(route('tools.show', 'calculadora-de-interes'), false)
            ->assertSee('application/ld+json', false)
            ->assertSee('WebApplication', false)
            ->assertSee('BreadcrumbList', false);

        $this->get('/herramientas?q=interes')
            ->assertOk()
            ->assertSee('Calculadora de interés');
    }

    public function test_productivity_category_and_tools_are_available(): void
    {
        $this->get('/categorias/productividad')
            ->assertOk()
            ->assertSee('Cronómetro')
            ->assertSee('Temporizador Pomodoro')
            ->assertSee('Calculadora de horas trabajadas');

        $this->get('/herramientas?q=pomodoro')
            ->assertOk()
            ->assertSee('Temporizador Pomodoro');

        $this->get('/herramientas/calculadora-de-fechas')
            ->assertOk()
            ->assertSee('Calculadora de fechas')
            ->assertSee('dateCalculator()', false);
    }

    public function test_developer_tools_category_and_pages_are_available(): void
    {
        $this->get('/categorias/desarrollo')
            ->assertOk()
            ->assertSee('Probador de expresiones Regex')
            ->assertSee('Formateador SQL');

        $this->get('/herramientas?q=uuid')
            ->assertOk()
            ->assertSee('Generador de UUID');

        $this->get('/herramientas/formateador-sql')
            ->assertOk()
            ->assertSee('Formateador SQL')
            ->assertSee('sqlFormatter()', false);
    }

    public function test_finance_category_and_tools_are_available(): void
    {
        $this->get('/categorias/finanzas')
            ->assertOk()
            ->assertSee('Calculadora de préstamos')
            ->assertSee('Calculadora de inflación');

        $this->get('/herramientas?q=propina')
            ->assertOk()
            ->assertSee('Calculadora de propinas');

        $this->get('/herramientas/calculadora-de-prestamos')
            ->assertOk()
            ->assertSee('Calculadora de préstamos')
            ->assertSee('loanCalculator()', false);
    }

    public function test_student_category_and_tools_are_available(): void
    {
        $this->get('/categorias/estudiantes')
            ->assertOk()
            ->assertSee('Calculadora de notas')
            ->assertSee('Tabla periódica');

        $this->get('/herramientas?q=notas')
            ->assertOk()
            ->assertSee('Calculadora de notas');

        $this->get('/herramientas/tabla-periodica')
            ->assertOk()
            ->assertSee('Tabla periódica interactiva')
            ->assertSee('periodicTable()', false);
    }

    public function test_sitemap_lists_published_content_only(): void
    {
        $draft = Tool::factory()->create(['slug' => 'borrador-sitemap']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('tools.show', 'calculadora-de-porcentajes'), false)
            ->assertSee(route('categories.show', 'matematicas'), false)
            ->assertDontSee($draft->slug, false);
    }

    public function test_contact_page_renders(): void
    {
        $this->get('/contacto')
            ->assertOk()
            ->assertSee('Envíanos un mensaje')
            ->assertSee('Sugiere una herramienta');
    }
}
