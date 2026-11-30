<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_pages_and_auth_pages_share_the_email_action(): void
    {
        $this->seedPortalData();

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

    public function test_course_pages_use_model_binding_and_show_course_details(): void
    {
        $this->seedPortalData();
        $course = Course::query()->where('code', 'ITT101')->firstOrFail();

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee(route('courses.show', $course));

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Computer Information Systems')
            ->assertSee('3 credits')
            ->assertSee('Introduction to computer hardware and software.')
            ->assertSee('None');

        $this->get(route('courses.show', 999999))->assertNotFound();
    }

    public function test_courses_api_returns_all_courses_as_json(): void
    {
        $this->seedPortalData();

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(10)
            ->assertJsonStructure([[
                'id',
                'code',
                'name',
                'credits',
                'prerequisites',
                'description',
                'created_at',
            ]])
            ->assertJsonFragment([
                'code' => 'ITT101',
                'name' => 'Computer Information Systems',
            ]);
    }

    public function test_staff_profiles_show_their_photo_and_direct_contact_links(): void
    {
        $this->seedPortalData();
        $person = Staff::query()->where('email', 'taylor.morgan@example.test')->firstOrFail();

        $this->assertTrue(Storage::disk('public')->exists($person->photo));

        $this->get(route('staff.index'))
            ->assertOk()
            ->assertSee('Portrait of Taylor Morgan')
            ->assertSee('storage/staff/seeded/taylor-morgan.svg')
            ->assertSee('tel:2025550101')
            ->assertSee('mailto:taylor.morgan@example.test');
    }

    public function test_social_page_embeds_supported_platforms_and_links_instagram_profile(): void
    {
        $this->get(route('social'))
            ->assertOk()
            ->assertSee('facebook.com/plugins/page.php')
            ->assertSee('twitter-timeline')
            ->assertSee('platform.twitter.com/widgets.js')
            ->assertSee('instagram.com/uccjamaica')
            ->assertSee('Instagram provides official embeds for individual public posts and reels');
    }

    private function seedPortalData(): void
    {
        Storage::fake('public');
        $this->seed();
    }
}
