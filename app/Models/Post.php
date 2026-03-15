<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;
    protected $table = 'post';
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'thumbnail',
        'type',
        'status',
        'topic_id',
        'created_by'
    ];
}
