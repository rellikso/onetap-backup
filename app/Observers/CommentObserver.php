<?php

namespace App\Observers;

use App\Models\Comments;

class CommentObserver
{
    /**
     * Handle the Comments "created" event.
     */
    public function created(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "updated" event.
     */
    public function updated(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "deleting" event.
     */
    public function deleting(Comments $comment): void
    {
        Comments::where(['parent_id' => $comment->id])
            ->delete();
    }

    /**
     * Handle the Comments "deleted" event.
     */
    public function deleted(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "restored" event.
     */
    public function restored(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "force deleted" event.
     */
    public function forceDeleted(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "saving" event.
     */
    public function saving(Comments $comment): void
    {
        //
    }

    /**
     * Handle the Comments "saved" event.
     */
    public function saved(Comments $comment): void
    {
        //
    }
}
