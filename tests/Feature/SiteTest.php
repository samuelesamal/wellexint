<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public function test_main_pages_render(): void
    {
        foreach (['home', 'about', 'services.index', 'projects', 'contact'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Wellex', false);
        }
    }

    public function test_every_service_page_renders(): void
    {
        foreach (config('site.services') as $slug => $service) {
            $this->get(route('services.show', $slug))->assertOk()->assertSee($service['heading']);
        }

        $this->get('/services/unknown')->assertNotFound();
    }

    public function test_old_html_urls_redirect(): void
    {
        $this->get('/about.html')->assertRedirect(route('about'));
        $this->get('/service-kitchen.html')->assertRedirect(route('services.show', 'kitchen'));
    }

    public function test_contact_form_validates_and_sends(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $this->postJson(route('contact.send'), [])->assertUnprocessable();

        Mail::fake();
        $this->postJson(route('contact.send'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Kitchen quote',
            'message' => 'I would like a quote for a new kitchen.',
        ])->assertOk();
    }
}
