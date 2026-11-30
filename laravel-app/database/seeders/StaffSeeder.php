<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => 'Taylor Morgan',
                'position' => 'Director of Information Technology',
                'phone' => '202-555-0101',
                'email' => 'taylor.morgan@example.test',
                'photo' => 'staff/seeded/taylor-morgan.svg',
                'portrait_source' => 'taylor-morgan.svg',
            ],
            [
                'name' => 'Riley Chen',
                'position' => 'Senior Software Engineering Lecturer',
                'phone' => '202-555-0102',
                'email' => 'riley.chen@example.test',
                'photo' => 'staff/seeded/riley-chen.svg',
                'portrait_source' => 'riley-chen.svg',
            ],
            [
                'name' => 'Jordan Ellis',
                'position' => 'Database Systems Lecturer',
                'phone' => '202-555-0103',
                'email' => 'jordan.ellis@example.test',
                'photo' => 'staff/seeded/jordan-ellis.svg',
                'portrait_source' => 'jordan-ellis.svg',
            ],
            [
                'name' => 'Casey Patel',
                'position' => 'Network Security Lecturer',
                'phone' => '202-555-0104',
                'email' => 'casey.patel@example.test',
                'photo' => 'staff/seeded/casey-patel.svg',
                'portrait_source' => 'casey-patel.svg',
            ],
            [
                'name' => 'Avery Brooks',
                'position' => 'IT Program Coordinator',
                'phone' => '202-555-0105',
                'email' => 'avery.brooks@example.test',
                'photo' => 'staff/seeded/avery-brooks.svg',
                'portrait_source' => 'avery-brooks.svg',
            ],
        ];

        foreach ($staffMembers as $staffMember) {
            $sourcePath = public_path('images/staff/'.$staffMember['portrait_source']);
            $portrait = file_get_contents($sourcePath);

            if ($portrait === false || ! Storage::disk('public')->put($staffMember['photo'], $portrait)) {
                throw new RuntimeException('A seeded staff portrait could not be stored.');
            }

            unset($staffMember['portrait_source']);

            Staff::updateOrCreate(
                ['email' => $staffMember['email']],
                $staffMember,
            );
        }
    }
}
