<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $posts = Post::latest("created_at")->take(3)->get();
        return view("pages.home.index",compact("posts"));
    }

    public function posts(){
        $posts = Post::paginate(9);
        return view("pages.home.posts",compact("posts"));
    }

    public function details($id){
        $post = Post::findOrFail($id);
        return view("pages.home.details", compact("post"));
    }


    public function notification(){
        return view("pages.home.notification");
    }
}
