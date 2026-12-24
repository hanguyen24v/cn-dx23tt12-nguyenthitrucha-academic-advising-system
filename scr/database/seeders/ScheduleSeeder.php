<?php

namespace Database\Seeders;

use App\Models\AdvisorAvailability;
use App\Models\AdvisorProfile;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            ['08:00:00', '09:30:00'],
            ['10:00:00', '11:30:00'],
            ['14:00:00', '15:30:00'],
        ];

        foreach (AdvisorProfile::all() as $index => $profile) {
            for ($day = 1; $day <= 7; $day++) {
                $date = now()->addDays($day);
                if ($date->isWeekend()) {
                    continue;
                }
                foreach ($slots as $slotIndex => [$start, $end]) {
                    // Mỗi giảng viên mở các ca khác nhau để dữ liệu mẫu phong phú
                    if (($day + $slotIndex + $index) % 4 === 0) {
                        continue;
                    }
                    $exists = AdvisorAvailability::where('advisor_profile_id', $profile->id)
                        ->whereDate('available_date', $date->toDateString())
                        ->where('start_time', $start)
                        ->exists();

                    if (! $exists) {
                        AdvisorAvailability::create([
                            'advisor_profile_id' => $profile->id,
                            'available_date' => $date->toDateString(),
                            'start_time' => $start,
                            'end_time' => $end,
                        ]);
                    }
                }
            }
        }
    }
}
