<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingWhatsappTest extends TestCase
{
    public function test_all_landings_share_the_configured_sales_destination(): void
    {
        config([
            'whatsapp.enabled' => true,
            'whatsapp.phone' => '+57 (300) 000-0000',
            'whatsapp.message' => 'Hola, información de Movistar & sus planes.',
        ]);

        foreach (['/', '/internet-movil', '/internet-hogar', '/movil'] as $path) {
            $response = $this->get($path.'?tsource=63')->assertOk();
            $document = new \DOMDocument();
            @$document->loadHTML($response->getContent());
            $xpath = new \DOMXPath($document);
            $links = $xpath->query('//a[@data-whatsapp-float]');

            $this->assertCount(1, $links);
            $link = $links->item(0);
            $this->assertSame('https://wa.me/573000000000?text=Hola%2C%20informaci%C3%B3n%20de%20Movistar%20%26%20sus%20planes.', $link->getAttribute('href'));
            $this->assertSame('63', $link->getAttribute('data-tsource'));
            $this->assertSame('_blank', $link->getAttribute('target'));
            $this->assertSame('noopener noreferrer', $link->getAttribute('rel'));
            $this->assertStringContainsString('WhatsApp', $link->getAttribute('aria-label'));
        }
    }

    public function test_disabled_or_invalid_destinations_never_show_a_broken_contact_link(): void
    {
        config(['whatsapp.enabled' => true]);

        foreach (['', '300', '0 300 000 0000', 'https://example.com', '573000000000abc'] as $phone) {
            config(['whatsapp.phone' => $phone]);
            $this->get('/movil')->assertOk()->assertDontSee('data-whatsapp-float', false);
        }

        config(['whatsapp.enabled' => false, 'whatsapp.phone' => '573000000000']);
        $this->get('/movil')->assertOk()->assertDontSee('data-whatsapp-float', false);
    }

    public function test_status_and_legal_pages_do_not_add_a_sales_button(): void
    {
        config(['whatsapp.enabled' => true, 'whatsapp.phone' => '573000000000']);

        $this->get('/gracias')->assertOk()->assertDontSee('data-whatsapp-float', false);
        $this->get('/privacy')->assertOk()->assertDontSee('data-whatsapp-float', false);
        $this->get('/pagina-inexistente-whatsapp')->assertNotFound()->assertDontSee('data-whatsapp-float', false);
    }
}
