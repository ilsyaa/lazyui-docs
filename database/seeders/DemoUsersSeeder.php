<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $departmentNames = [
            'Engineering',
            'Design',
            'Product',
            'Operations',
            'Marketing',
            'Security',
        ];

        $departmentIds = [];
        foreach ($departmentNames as $name) {
            $departmentIds[] = Department::firstOrCreate(['name' => $name])->id;
        }

        $targetCount = 1500;
        $existingCount = User::count();
        $toInsert = $targetCount - $existingCount;

        if ($toInsert <= 0) {
            return;
        }

        $firstNames = ['Aulia', 'Nadia', 'Rizky', 'Siti', 'Budi', 'Dina', 'Fajar', 'Laras', 'Hendra', 'Maya', 'Dimas', 'Putri', 'Bagas', 'Rina', 'Ilham', 'Dewi', 'Reza', 'Tania', 'Yusuf', 'Anisa', 'Fikri', 'Intan', 'Galih', 'Citra'];
        $lastNames = ['Rahman', 'Kusuma', 'Pratama', 'Marlina', 'Santoso', 'Wijaya', 'Nugroho', 'Putri', 'Gunawan', 'Sari', 'Saputra', 'Amelia', 'Hidayat', 'Permata', 'Maulana', 'Lestari', 'Setiawan', 'Utami', 'Hakim', 'Kurniawan'];
        $roles = ['Admin', 'Engineer', 'Designer', 'Reviewer', 'Editor', 'Viewer'];
        $statuses = ['active', 'active', 'active', 'pending', 'inactive'];
        $passwordHash = Hash::make('password');
        $now = now();

        $batch = [];
        $startSeq = $existingCount + 1;

        for ($i = 0; $i < $toInsert; $i++) {
            $seq = $startSeq + $i;
            $first = $firstNames[$seq % count($firstNames)];
            $last = $lastNames[(int) ($seq / count($firstNames)) % count($lastNames)];
            $status = $statuses[$seq % count($statuses)];
            $daysAgo = ($seq * 7) % 730;

            $batch[] = [
                'department_id' => $departmentIds[$seq % count($departmentIds)],
                'name' => "{$first} {$last}",
                'email' => strtolower("{$first}.{$last}.{$seq}@lazyui.dev"),
                'role' => $roles[$seq % count($roles)],
                'status' => $status,
                'salary' => 3800 + (($seq * 137) % 5200),
                'joined_at' => $now->copy()->subDays($daysAgo)->toDateString(),
                'password' => $passwordHash,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) === 500) {
                DB::table('users')->insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            DB::table('users')->insert($batch);
        }
    }
}
