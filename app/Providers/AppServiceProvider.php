<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set Thai locale for Carbon
        Carbon::setLocale('th');

        // Add custom Carbon macro for Thai date formatting
        Carbon::macro('thaiDate', function () {
            $thaiMonths = [
                1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
            ];

            $thaiDays = [
                'Sunday' => 'อาทิตย์', 'Monday' => 'จันทร์', 'Tuesday' => 'อังคาร',
                'Wednesday' => 'พุธ', 'Thursday' => 'พฤหัสบดี', 'Friday' => 'ศุกร์', 'Saturday' => 'เสาร์'
            ];

            $day = $this->day;
            $month = $thaiMonths[$this->month];
            $year = $this->year + 543; // Convert to Buddhist year
            $dayName = $thaiDays[$this->englishDayOfWeek];

            return "$dayName ที่ $day $month $year";
        });

        // Add custom Carbon macro for short Thai date
        Carbon::macro('thaiShortDate', function () {
            $thaiMonths = [
                1 => 'ม.ค.', 2 => 'ก.พ.', 3 => 'มี.ค.', 4 => 'เม.ย.',
                5 => 'พ.ค.', 6 => 'มิ.ย.', 7 => 'ก.ค.', 8 => 'ส.ค.',
                9 => 'ก.ย.', 10 => 'ต.ค.', 11 => 'พ.ย.', 12 => 'ธ.ค.'
            ];

            $day = $this->day;
            $month = $thaiMonths[$this->month];
            $year = $this->year + 543;

            return "$day $month $year";
        });

        // Add custom Carbon macro for Thai datetime
        Carbon::macro('thaiDateTime', function () {
            $thaiMonths = [
                1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
            ];

            $day = $this->day;
            $month = $thaiMonths[$this->month];
            $year = $this->year + 543;
            $time = $this->format('H:i');

            return "$day $month $year เวลา $time น.";
        });
    }
}
