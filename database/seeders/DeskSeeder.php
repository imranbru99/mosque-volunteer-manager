<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KhidmahShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 1'],
            [
                'volunteer' => 'Volunteer 1',
                'shift_on' => '2026-12-02',
                'duty' => 'iftar',
                'masjid_name' => 'Masjid 1',
                'confirmed' => true,
                'hours' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\KhidmahShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 2'],
            [
                'volunteer' => 'Volunteer 2',
                'shift_on' => '2026-12-03',
                'duty' => 'cleaning',
                'masjid_name' => 'Masjid 2',
                'confirmed' => false,
                'hours' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\KhidmahShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 3'],
            [
                'volunteer' => 'Volunteer 3',
                'shift_on' => '2026-12-04',
                'duty' => 'security',
                'masjid_name' => 'Masjid 3',
                'confirmed' => true,
                'hours' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Khidmahrota Masjid',
                'reach' => 'desk1@mosque-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Khidmahrota Masjid',
                'reach' => 'desk2@mosque-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Khidmahrota Masjid',
                'reach' => 'desk3@mosque-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
