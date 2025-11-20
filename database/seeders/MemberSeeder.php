<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['nama_member' => 'John Doe', 'nomor_member' => '1234567890123456', 'no_telepon' => '081234567890'],
            ['nama_member' => 'Jane Smith', 'nomor_member' => '1234567890123457', 'no_telepon' => '081234567891'],
            ['nama_member' => 'Ahmad Rizki', 'nomor_member' => '1234567890123458', 'no_telepon' => '081234567892'],
            ['nama_member' => 'Siti Nurhaliza', 'nomor_member' => '1234567890123459', 'no_telepon' => '081234567893'],
            ['nama_member' => 'Budi Santoso', 'nomor_member' => '1234567890123460', 'no_telepon' => '081234567894'],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
