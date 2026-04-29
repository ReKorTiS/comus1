<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

#[Fillable(['name', 'slug', 'parent_id','image','content'])]
class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    // public $fillable = ['name', 'slug', 'parent_id','image','content'];
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}