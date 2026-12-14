<?php
/**
 * Jalali (Persian/Shamsi) Date Library
 * تبدیل تاریخ میلادی به شمسی و برعکس
 */

class Jalali
{
    /**
     * میلادی به شمسی
     * gregorianToJalali(2024, 3, 20) => [1403, 1, 1]
     */
    public static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $g_days_in_month = [31,28,31,30,31,30,31,31,30,31,30,31];
        $j_days_in_month = [31,31,31,31,31,31,30,30,30,30,30,29];

        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = 355666
            + (365 * $gy)
            + self::div($gy2 + 3, 4)
            - self::div($gy2 + 99, 100)
            + self::div($gy2 + 399, 400);

        for ($i = 0; $i < $gm - 1; $i++) {
            $days += $g_days_in_month[$i];
        }
        $days += $gd;

        $jy = -1595 + (33 * self::div($days, 12053));
        $days %= 12053;

        $jy += 4 * self::div($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += self::div($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        $jm = 0;
        for ($i = 0; $i < 11; $i++) {
            if ($days >= $j_days_in_month[$i]) {
                $days -= $j_days_in_month[$i];
                $jm++;
            } else {
                break;
            }
        }

        return [$jy, $jm + 1, $days + 1];
    }

    /**
     * شمسی به میلادی
     * jalaliToGregorian(1403, 1, 1) => [2024, 3, 20]
     */
    public static function jalaliToGregorian(int $jy, int $jm, int $jd): array
    {
        $jy -= 979;
        $jm -= 1;
        $jd -= 1;

        $j_day_no = 365 * $jy + self::div($jy, 33) * 8 + self::div($jy % 33 + 3, 4);
        $j_mi = [31,31,31,31,31,31,30,30,30,30,30,29];
        for ($i = 0; $i < $jm; $i++) {
            $j_day_no += $j_mi[$i];
        }
        $j_day_no += $jd;

        $g_day_no = $j_day_no + 79;
        $gy = 1600 + 400 * self::div($g_day_no, 146097);
        $g_day_no %= 146097;

        $leap = true;
        if ($g_day_no >= 36525) {
            $g_day_no--;
            $gy += 100 * self::div($g_day_no, 36524);
            $g_day_no %= 36524;
            if ($g_day_no >= 365) {
                $g_day_no++;
            } else {
                $leap = false;
            }
        }

        $gy += 4 * self::div($g_day_no, 1461);
        $g_day_no %= 1461;

        if ($g_day_no >= 366) {
            $leap = false;
            $g_day_no--;
            $gy += self::div($g_day_no, 365);
            $g_day_no %= 365;
        }

        $g_mi = [31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        for ($gm = 0; $gm < 12 && $g_day_no >= $g_mi[$gm]; $gm++) {
            $g_day_no -= $g_mi[$gm];
        }

        return [$gy, $gm + 1, $g_day_no + 1];
    }

    /**
     * فرمت نمایش تاریخ شمسی
     * از MySQL DATE string یا timestamp
     *
     * @param string|int $date  رشته DATE میلادی (مثل '2024-03-20') یا Unix timestamp
     * @param string $format    فرمت خروجی: Y=سال، m=ماه، d=روز، F=نام ماه
     * @return string
     */
    public static function format(string|int $date, string $format = 'Y/m/d'): string
    {
        if (is_int($date)) {
            [$gy, $gm, $gd] = [
                (int)date('Y', $date),
                (int)date('n', $date),
                (int)date('j', $date),
            ];
        } else {
            [$gy, $gm, $gd] = array_map('intval', explode('-', substr($date, 0, 10)));
        }

        [$jy, $jm, $jd] = self::gregorianToJalali($gy, $gm, $gd);

        $monthNames = [
            1=>'فروردین',2=>'اردیبهشت',3=>'خرداد',
            4=>'تیر',5=>'مرداد',6=>'شهریور',
            7=>'مهر',8=>'آبان',9=>'آذر',
            10=>'دی',11=>'بهمن',12=>'اسفند',
        ];

        $result = $format;
        $result = str_replace('Y', $jy, $result);
        $result = str_replace('m', str_pad($jm, 2, '0', STR_PAD_LEFT), $result);
        $result = str_replace('n', $jm, $result);
        $result = str_replace('d', str_pad($jd, 2, '0', STR_PAD_LEFT), $result);
        $result = str_replace('j', $jd, $result);
        $result = str_replace('F', $monthNames[$jm], $result);

        return $result;
    }

    /**
     * تاریخ شمسی (از input کاربر) را به DATE میلادی برای ذخیره در MySQL برمی‌گردونه
     *
     * @param string $jalaliDate  مثل '1403/01/15' یا '1403-01-15'
     * @return string             مثل '2024-04-04' (برای ذخیره در MySQL)
     */
    public static function toMysqlDate(string $jalaliDate): string
    {
        $parts = preg_split('/[-\/]/', $jalaliDate);
        [$jy, $jm, $jd] = array_map('intval', $parts);
        [$gy, $gm, $gd] = self::jalaliToGregorian($jy, $jm, $jd);
        return sprintf('%04d-%02d-%02d', $gy, $gm, $gd);
    }

    /**
     * امروز به شمسی
     */
    public static function today(string $format = 'Y/m/d'): string
    {
        return self::format(date('Y-m-d'), $format);
    }

    private static function div(int $a, int $b): int
    {
        return (int)($a / $b);
    }
}