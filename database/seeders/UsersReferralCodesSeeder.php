<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UsersReferralCodesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $codesCount = 1;

            while ($codesCount > 0) {
                $refCode = Str::random(12);

                $codesCount = User::where('referral_code', $refCode)
                    ->count();
            }

            $user->update(['referral_code' => $refCode]);
        }
    }
}
