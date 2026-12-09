<?php

namespace Tests\Feature;

use Admark\GoContact\GoContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TigoCampaignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'tigo.enabled' => true,
            'tigo.database_id' => '77',
            'tigo.privacy_url' => 'https://example.test/tigo/privacy',
            'gocontact.base_url' => 'https://gocontact.test',
            'gocontact.username' => 'test-user',
            'gocontact.password' => 'test-password',
            'gocontact.database_id' => '44',
            'gocontact.routing.alternate_database_id' => '56',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            '*/auth/token' => Http::response(['token' => 'test-token']),
            '*/databases/*/contacts' => Http::response(['id' => 'tigo-contact']),
        ]);
        $this->app->instance(Factory::class, Http::getFacadeRoot());
        $this->app->forgetInstance(GoContact::class);
    }

    public function test_landing_has_its_own_brand_and_form_and_is_not_indexed(): void
    {
        $this->get('/tigo?tsource=8520')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertSee('¿Hablamos?')->assertSee('name="name"', false)
            ->assertSee('name="phone"', false)->assertSee('/tigo/formulario?tsource=8520', false)
            ->assertDontSee('Movistar')->assertDontSee('googletagmanager')
            ->assertDontSee('name="servicios"', false)->assertViewHas('ready', true);
        $this->get('/tigo/gracias?tsource=8520')->assertRedirect(route('tigo.index', ['tsource' => '8520']));
    }

    public function test_tigo_urls_require_the_source_on_every_request(): void
    {
        // A valid visit must not grant access to URLs without the query parameter.
        $this->get('/tigo?tsource=8520')->assertOk();
        $this->withSession(['tigo.success' => true]);

        foreach (['', '?tsource=', '?tsource=0', '?tsource=8521', '?tsource=8520abc', '?tsource[]=8520'] as $query) {
            foreach (['/tigo', '/tigo/gracias'] as $path) {
                $this->get($path.$query)->assertNotFound()
                    ->assertHeader('Cache-Control', 'no-store, private')
                    ->assertDontSee('data-tigo-form', false);
            }
            $this->postJson('/tigo/formulario'.$query, array_merge($this->data(), ['tsource' => '8520']))
                ->assertNotFound();
        }
        $this->head('/tigo')->assertNotFound();
        $this->head('/tigo?tsource=8520')->assertOk();
        $this->get('/tigo/gracias?tsource=8520')->assertOk();
        $this->assertDatabaseCount('forms', 0);
        Http::assertNothingSent();
    }

    public function test_links_and_html_error_redirects_preserve_the_source(): void
    {
        $response = $this->get('/tigo?tsource=8520&utm_campaign=sms')->assertOk();
        $document = new \DOMDocument();
        @$document->loadHTML($response->getContent());
        $xpath = new \DOMXPath($document);
        foreach ($xpath->query('//a[contains(@href,"/tigo?")]/@href | //form/@action') as $attribute) {
            parse_str(parse_url($attribute->value, PHP_URL_QUERY) ?? '', $query);
            $this->assertSame('8520', $query['tsource'] ?? null);
        }

        config(['tigo.enabled' => false]);
        $this->post('/tigo/formulario?tsource=8520', $this->data())
            ->assertRedirect(route('tigo.index', ['tsource' => '8520']))
            ->assertSessionHasErrors('submission');
    }

    public function test_preview_blocks_submission_without_persisting_or_contacting_gocontact(): void
    {
        foreach ([
            ['tigo.enabled' => false],
            ['tigo.enabled' => true, 'tigo.database_id' => null],
            ['tigo.database_id' => '44'],
            ['tigo.database_id' => '56'],
            ['tigo.database_id' => '77', 'tigo.privacy_url' => null],
        ] as $settings) {
            config($settings);
            $this->get('/tigo?tsource=8520')->assertOk()->assertViewHas('ready', false)->assertSee('disabled', false);
            $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertStatus(503)->assertJson(['status' => false]);
        }
        $this->assertDatabaseCount('forms', 0);
        $this->assertDatabaseCount('gocontact_routing_assignments', 0);
        Http::assertNothingSent();
    }

    public function test_validates_fields_and_consent_before_saving(): void
    {
        $this->postJson('/tigo/formulario?tsource=8520', ['name' => 'A', 'phone' => '123', 'legal' => false])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'phone', 'legal']);
        $this->postJson('/tigo/formulario?tsource=8520', ['name' => ['invalid'], 'phone' => ['invalid']])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'phone', 'legal']);
        $this->assertDatabaseCount('forms', 0);
        Http::assertNothingSent();
    }

    public function test_sends_only_to_tigo_and_ignores_client_destination_and_metadata(): void
    {
        $counter = DB::table('gocontact_routing_counters')->first();
        $this->get('/tigo?tsource=8520&utm_source=sms&utm_campaign=lanzamiento');
        $this->postJson('/tigo/formulario?tsource=8520', array_merge($this->data(), [
            'name' => '  Ana   Pérez ', 'phone' => '+57 300 123 4567',
            'database_id' => '44', 'form_id' => 999, 'provider' => 'movistar',
            'id_version' => 'index', 'tsource' => '0', 'utm_campaign' => 'forged',
        ]))->assertOk()->assertJson(['status' => true, 'redirect' => route('tigo.thanks', ['tsource' => '8520'])]);

        $this->assertDatabaseHas('forms', [
            'name' => 'Ana Pérez', 'phone' => '3001234567', 'id_version' => 'tigo-sms',
            'tsource' => '8520', 'provider' => 'tigo', 'queued' => 0, 'inconcert_status' => 1,
        ]);
        $this->assertDatabaseHas('gocontact_routing_assignments', ['database_id' => '77']);
        $this->assertDatabaseHas('gocontact_submissions', ['database_id' => '77', 'successful' => true]);
        $this->assertEquals($counter, DB::table('gocontact_routing_counters')->first());
        $metadata = json_decode(DB::table('forms')->value('form_data'), true);
        $this->assertSame('lanzamiento', $metadata['tracking']['utm_campaign']);
        $this->assertSame('https://example.test/tigo/privacy', $metadata['privacy_url']);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/databases/77/contacts')
            && $request->data() === ['contact' => 'Ana Pérez', 'first_phone' => '3001234567', 'direct_to_hopper' => true]);
        $this->get('/tigo/gracias?tsource=8520')->assertOk()->assertSee('¡Gracias por')->assertDontSee('Movistar');
    }

    public function test_failed_submission_retries_the_same_form_and_original_destination(): void
    {
        Http::swap(new Factory());
        Http::preventStrayRequests();
        Http::fake([
            '*/auth/token' => Http::response(['token' => 'test-token']),
            '*/databases/*/contacts' => Http::sequence()->push(['error' => 'unavailable'], 503)->push(['id' => 'retried-contact']),
        ]);
        $this->app->instance(Factory::class, Http::getFacadeRoot());
        $this->app->forgetInstance(GoContact::class);
        $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertStatus(503)->assertJson(['status' => false]);
        $this->assertDatabaseHas('forms', ['queued' => 0, 'inconcert_status' => 0]);
        $this->get('/tigo/gracias?tsource=8520')->assertRedirect(route('tigo.index', ['tsource' => '8520']));

        config(['tigo.database_id' => '88']);
        $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertOk();
        $this->assertDatabaseCount('forms', 1);
        $this->assertDatabaseCount('gocontact_routing_assignments', 1);
        $this->assertDatabaseCount('gocontact_submissions', 2);
        $this->assertDatabaseHas('gocontact_submissions', ['database_id' => '77', 'successful' => true]);
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), '/databases/88/'));

        $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertOk();
        $this->assertDatabaseCount('forms', 1);
        $this->assertDatabaseCount('gocontact_submissions', 2);
    }

    public function test_native_html_form_works_without_javascript(): void
    {
        $this->post('/tigo/formulario?tsource=8520', $this->data())->assertRedirect(route('tigo.thanks', ['tsource' => '8520']));
        $this->get('/tigo/gracias?tsource=8520')->assertOk();
    }

    public function test_submission_is_rate_limited(): void
    {
        config(['tigo.enabled' => false]);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertStatus(503);
        }
        $this->postJson('/tigo/formulario?tsource=8520', $this->data())->assertStatus(429);
        Http::assertNothingSent();
    }

    private function data(): array
    {
        return ['name' => 'Ana Pérez', 'phone' => '3001234567', 'legal' => '1'];
    }
}
