<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_authentication_and_staff_access(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.courses.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $admin = $this->seedPortalData();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administration');

        $this->actingAs($admin)->get(route('admin.courses.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.staff.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk();
    }

    public function test_staff_admin_can_create_update_and_delete_courses(): void
    {
        $admin = $this->seedPortalData();
        $this->actingAs($admin);

        $this->post(route('admin.courses.store'), [
            'code' => 'new123',
            'name' => 'New Course',
            'credits' => '3',
            'prerequisites' => '',
            'description' => 'A newly introduced course.',
        ])->assertRedirect(route('admin.courses.index'));

        $course = Course::query()->where('code', 'NEW123')->firstOrFail();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'prerequisites' => null]);

        $this->put(route('admin.courses.update', $course), [
            'code' => 'new123',
            'name' => 'Updated Course',
            'credits' => '4',
            'prerequisites' => 'ITT101',
            'description' => 'Updated course description.',
        ])->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'code' => 'NEW123',
            'name' => 'Updated Course',
            'credits' => 4,
        ]);

        $this->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_form_rejects_duplicate_codes_and_invalid_credits(): void
    {
        $admin = $this->seedPortalData();

        $this->actingAs($admin)
            ->from(route('admin.courses.create'))
            ->post(route('admin.courses.store'), [
                'code' => 'itt101',
                'name' => 'Duplicate Course',
                'credits' => '5',
                'description' => 'This course should not be saved.',
            ])
            ->assertRedirect(route('admin.courses.create'))
            ->assertSessionHasErrors(['code', 'credits']);

        $this->assertDatabaseMissing('courses', ['name' => 'Duplicate Course']);
    }

    public function test_staff_admin_can_upload_and_delete_a_staff_photo(): void
    {
        $admin = $this->seedPortalData();
        $this->actingAs($admin);

        $this->post(route('admin.staff.store'), [
            'name' => 'Morgan Example',
            'position' => 'Systems Analyst',
            'phone' => '876-555-0199',
            'email' => 'morgan@example.test',
            'photo' => UploadedFile::fake()->create('morgan.jpg', 10, 'image/jpeg'),
        ])->assertRedirect(route('admin.staff.index'));

        $person = Staff::query()->where('email', 'morgan@example.test')->firstOrFail();
        $this->assertStringStartsWith('staff/', $person->photo);
        Storage::disk('public')->assertExists($person->photo);

        $this->delete(route('admin.staff.destroy', $person))
            ->assertRedirect(route('admin.staff.index'));

        $this->assertDatabaseMissing('staff', ['id' => $person->id]);
        Storage::disk('public')->assertMissing($person->photo);
    }

    public function test_staff_admin_rejects_non_image_uploads(): void
    {
        $admin = $this->seedPortalData();

        $this->actingAs($admin)
            ->from(route('admin.staff.index'))
            ->post(route('admin.staff.store'), [
                'name' => 'Morgan Example',
                'position' => 'Systems Analyst',
                'phone' => '876-555-0199',
                'email' => 'morgan@example.test',
                'photo' => UploadedFile::fake()->create('document.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.staff.index'))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('staff', ['email' => 'morgan@example.test']);
    }

    public function test_messages_are_listed_newest_first(): void
    {
        $admin = $this->seedPortalData();
        $older = Message::create([
            'name' => 'Older Sender',
            'email' => 'older@example.test',
            'subject' => 'Older enquiry',
            'message' => 'This message arrived earlier.',
        ]);
        DB::table('messages')->where('id', $older->id)->update(['created_at' => now()->subDay()]);

        Message::create([
            'name' => 'Newer Sender',
            'email' => 'newer@example.test',
            'subject' => 'Newest enquiry',
            'message' => 'This message arrived later.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSeeInOrder(['Newest enquiry', 'Older enquiry']);
    }

    private function seedPortalData(): User
    {
        Storage::fake('public');
        $this->seed();

        return User::query()->where('email', 'admin@ucc.edu.jm')->firstOrFail();
    }
}
