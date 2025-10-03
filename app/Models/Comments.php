<?php

namespace App\Models;

use App\Observers\CommentObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([CommentObserver::class])]
class Comments extends Model
{
    use HasFactory;

    protected $fillable = ['parent_id', 'article_id', 'user_id', 'comment'];

    public function author(): HasOne
    {
        return  $this->hasOne(User::class, 'id', 'user_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Comments::class, 'parent_id', 'id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(CommentLikes::class, 'comment_id', 'id');
    }

    public function likesByCurrentUser(): HasMany
    {
        return $this->hasMany(CommentLikes::class, 'comment_id', 'id')
            ->where('user_id', auth()->id());
    }
}
