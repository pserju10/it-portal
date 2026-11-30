<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_pages_and_auth_pages_share_the_email_action(): void
    {
        $this->seed();

        foreach ([
            '/',
            '/staff',
            '/courses',
            '/admissions',
            '/social-media',
            '/contact',
            '/login',
            '/register',
        ] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Email the HOD');
        }

        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Email the HOD');

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Email the HOD');
    }

    public function test_contact_form_saves_valid_messages_and_rejects_short_messages(): void
    {
        $payload = [
            'name' => 'Jamie Example',
            'email' => 'jamie@example.test',
            'subject' => 'Course enquiry',
            'message' => 'I would like information about the IT programme.',
        ];

        $this->post('/contact', $payload)
            ->assertRedirect(route('contact.create'));

        $this->assertDatabaseHas('messages', [
            'email' => 'jamie@example.test',
            'subject' => 'Course enquiry',
        ]);

        $this->from('/contact')
            ->post('/contact', array_merge($payload, ['message' => 'Short']))
            ->assertRedirect('/contact')
            ->assertSessionHasErrors('message');
    }
}
