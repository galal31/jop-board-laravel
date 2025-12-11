<?php

namespace App\Models\user;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasUuids;
    protected $fillable = ['title'];


    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}

