<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_is_stored_and_returns_message(): void
    {
        $response = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'Nuevo@Ejemplo.com',
            'consent' => 1,
        ]);

        $response->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json->has('message'));

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'nuevo@ejemplo.com',
        ]);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        NewsletterSubscriber::create([
            'email' => 'duplicado@ejemplo.com',
            'subscribed_at' => now(),
        ]);

        $response = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'duplicado@ejemplo.com',
            'consent' => 1,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_consent_is_required(): void
    {
        $response = $this->postJson(route('newsletter.subscribe'), [
            'email' => 'sin-consentimiento@ejemplo.com',
            'consent' => 0,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('consent');

        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }
}
