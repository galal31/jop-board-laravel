<?php

namespace App\Http\Controllers;

use App\Models\user\Post;
use Illuminate\Http\Request;

class tagController extends Controller
{
    public function attach(){
        $post = Post::find(1);
        $post->tags()->attach([1]);
    }
}
