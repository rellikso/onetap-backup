<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategoryArticles extends Model
{
    use HasFactory;

    protected $fillable = ['blog_category_id', 'blog_article_id'];
}
