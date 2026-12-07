<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $nadia = User::firstOrCreate(
            ['email' => 'nadia.putri@relai.id'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('password123'),
                'initials' => 'NP',
                'preferred_lang' => 'id',
                'preferred_theme' => 'light',
            ]
        );

        $raka = User::firstOrCreate(
            ['email' => 'raka.pratama@relai.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password123'),
                'initials' => 'RP',
                'preferred_lang' => 'id',
                'preferred_theme' => 'light',
            ]
        );

        $ipa2 = Classroom::firstOrCreate(
            ['code' => 'IPA2-9X'],
            [
                'leader_id' => $raka->id,
                'name' => 'XI IPA 2',
                'ab' => 'XI',
                'school' => 'SMA Negeri 1',
                'academic_year' => '2026/2027',
                'color' => '#3E0F8D',
            ]
        );

        $ipa2->members()->syncWithoutDetaching([
            $raka->id => ['role' => 'ketua'],
            $nadia->id => ['role' => 'anggota'],
        ]);

        $rpl1 = Classroom::firstOrCreate(
            ['code' => 'RPL-7MZ'],
            [
                'leader_id' => $nadia->id,
                'name' => 'XII RPL 1',
                'ab' => 'XR',
                'school' => 'SMK Negeri 1',
                'academic_year' => '2026/2027',
                'color' => '#3E0F8D',
            ]
        );

        $rpl1->members()->syncWithoutDetaching([
            $nadia->id => ['role' => 'ketua'],
        ]);

        if ($ipa2->tasks()->count() === 0) {
            $t1 = Task::create([
                'classroom_id' => $ipa2->id,
                'category' => 'tugas',
                'ket' => 'Laporan praktikum uji makanan (Bab 3)',
                'mapel' => 'Biologi',
                'guru' => 'Bu Rahma Sari',
                'jenis' => 'luring',
                'deadline_date' => '2026-11-28',
                'deadline_time' => '08:00:00',
            ]);

            $t2 = Task::create([
                'classroom_id' => $ipa2->id,
                'category' => 'tugas',
                'ket' => 'Kerjakan soal latihan limit fungsi no. 1-15',
                'mapel' => 'Matematika',
                'guru' => 'Pak Dedi Kurniawan',
                'jenis' => 'daring',
                'deadline_date' => '2026-11-26',
                'deadline_time' => '23:59:00',
            ]);

            // Centang pribadi milik Nadia Putri saja
            $nadia->completedTasks()->syncWithoutDetaching([$t2->id]);

            $g1 = Task::create([
                'classroom_id' => $ipa2->id,
                'category' => 'kelompok',
                'ket' => 'Presentasi ekosistem laut, 4 orang per kelompok',
                'mapel' => 'Biologi',
                'guru' => 'Bu Rahma Sari',
                'jenis' => 'luring',
                'deadline_date' => '2026-12-02',
                'deadline_time' => '10:15:00',
                'group_name' => 'Kelompok 3 - Terumbu',
            ]);
            $g1->groupMembers()->createMany([
                ['member_name' => 'Nadia Putri'],
                ['member_name' => 'Fajar Nugroho'],
                ['member_name' => 'Salsa Aulia'],
            ]);
            unset($t1);
        }
    }
}
