<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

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
                'photo' => 'images/staff/taylor-morgan.svg',
            ],
            [
                'name' => 'Riley Chen',
                'position' => 'Senior Software Engineering Lecturer',
                'phone' => '202-555-0102',
                'email' => 'riley.chen@example.test',
                'photo' => 'images/staff/riley-chen.svg',
            ],
            [
                'name' => 'Jordan Ellis',
                'position' => 'Database Systems Lecturer',
                'phone' => '202-555-0103',
                'email' => 'jordan.ellis@example.test',
                'photo' => 'images/staff/jordan-ellis.svg',
            ],
            [
                'name' => 'Casey Patel',
                'position' => 'Network Security Lecturer',
                'phone' => '202-555-0104',
                'email' => 'casey.patel@example.test',
                'photo' => 'images/staff/casey-patel.svg',
            ],
            [
                'name' => 'Avery Brooks',
                'position' => 'IT Program Coordinator',
                'phone' => '202-555-0105',
                'email' => 'avery.brooks@example.test',
                'photo' => 'images/staff/avery-brooks.svg',
            ],
        ];

        foreach ($staffMembers as $staffMember) {
            Staff::updateOrCreate(
                ['email' => $staffMember['email']],
                $staffMember,
            );
        }
    }
}
