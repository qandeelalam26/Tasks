<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{ 
    use HasFactory;

    // optional: if table name is posts, Laravel will detect automatically
    // protected $table = 'posts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'content',
        'author',
    ];

    // optional: if you don’t want timestamps:
    // public $timestamps = false;
}
