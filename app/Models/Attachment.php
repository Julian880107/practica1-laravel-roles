<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class Attachment extends Model
{
    protected $fillable = [
        'post_id',
        'filename',
        'filepath',
        'filetype',
        'filesize',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
