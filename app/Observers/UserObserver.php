<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    /**
     * Handle the User "creating" event.
     */
    public function creating(User $user): void
    {
        if (!$user->slug) {
            if ($user->name) {
                $slug = Str::slug($user->name);
            } else {
                $slug = uniqid();
            }

            if (strpos($user->slug, $slug) === false) {
                $user->slug = $slug;

                if ($user->id) {
                    $user->slug .= '-' . $user->id;
                }
            }
        }

        $codesCount = 1;

        while ($codesCount > 0) {
            $refCode = Str::random(12);

            $codesCount = User::where('referral_code', $refCode)
                ->count();
        }

        $user->referral_code = $refCode;
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updating" event.
     */
    public function updating(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "saving" event.
     */
    public function saving(User $user): void
    {
        if ($user->avatar) {
            $user->avatar = str_replace('\\', '/', $user->avatar);
        }
    }

    /**
     * Handle the User "saved" event.
     */
    public function saved(User $user): void
    {
        if (strpos($user->slug, '-' . $user->id) === false) {
            if ($user->name) {
                $slug = Str::slug($user->name);
            } else {
                $slug = uniqid();
            }

            $slug .= '-' . $user->id;

            if ($user->slug !== $slug) {
                $user->slug = $slug;
                $user->saveQuietly();
            }
        }
    }
}
