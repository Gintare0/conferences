<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Temporary in-memory data for SD1.
 * In SD2 this class will be replaced by Eloquent models and a database.
 */
class SampleData
{
    public static function conferences(): array
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'Laravel Vilnius 2027',
                'description' => 'Konferencija apie Laravel karkaso naujienas ir gerąsias praktikas.',
                'speakers' => 'Jonas Jonaitis, Ona Onaitė',
                'date' => '2027-02-18',
                'time' => '10:00',
                'address' => 'Konstitucijos pr. 20, Vilnius',
            ],
            2 => [
                'id' => 2,
                'title' => 'Front-end diena',
                'description' => 'Šiuolaikiniai front-end įrankiai: Vite, Sass, Bootstrap.',
                'speakers' => 'Tomas Petraitis',
                'date' => '2027-03-12',
                'time' => '13:30',
                'address' => 'Savanorių pr. 1, Kaunas',
            ],
            3 => [
                'id' => 3,
                'title' => 'Git praktikumas',
                'description' => 'Versijų kontrolė komandiniuose projektuose.',
                'speakers' => 'Rūta Kazlauskienė',
                'date' => '2026-10-05',
                'time' => '09:00',
                'address' => 'Didlaukio g. 47, Vilnius',
            ],
            4 => [
                'id' => 4,
                'title' => 'QA ir testavimas 2026',
                'description' => 'Automatinis ir rankinis žiniatinklio sistemų testavimas.',
                'speakers' => 'Andrius Stankus, Eglė Vaitkutė',
                'date' => '2026-06-12',
                'time' => '11:00',
                'address' => 'Gedimino pr. 9, Vilnius',
            ],
        ];
    }

    public static function conference(int $id): array
    {
        $conferences = self::conferences();

        abort_unless(isset($conferences[$id]), 404);

        return $conferences[$id];
    }

    public static function plannedConferences(): array
    {
        return array_filter(self::conferences(), fn (array $conference) => ! self::isPast($conference));
    }

    public static function isPast(array $conference): bool
    {
        return Carbon::parse($conference['date'] . ' ' . $conference['time'])->isPast();
    }

    public static function users(): array
    {
        return [
            1 => ['id' => 1, 'first_name' => 'Gintarė', 'last_name' => 'Juodikaitienė', 'email' => 'gintare@example.com'],
            2 => ['id' => 2, 'first_name' => 'Lukas', 'last_name' => 'Jankauskas', 'email' => 'lukas@example.com'],
            3 => ['id' => 3, 'first_name' => 'Monika', 'last_name' => 'Žukauskaitė', 'email' => 'monika@example.com'],
            4 => ['id' => 4, 'first_name' => 'Paulius', 'last_name' => 'Butkus', 'email' => 'paulius@example.com'],
        ];
    }

    public static function user(int $id): array
    {
        $users = self::users();

        abort_unless(isset($users[$id]), 404);

        return $users[$id];
    }

    /**
     * Clients registered to the given conference.
     */
    public static function registeredClients(int $conferenceId): array
    {
        $registrations = [
            1 => [2, 3],
            2 => [4],
            3 => [2, 3, 4],
            4 => [3],
        ];

        $users = self::users();

        return array_map(fn (int $userId) => $users[$userId], $registrations[$conferenceId] ?? []);
    }
}
