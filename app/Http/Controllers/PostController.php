<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(){
        $posts = Post::latest()->get();
        return view('posts.index', ['posts'=> $posts]);
    }

    public function show($id){
        $post = Post::findOrFail($id);
        return view('posts.show', ['post'=> $post]);
    }

    public function create(){
        return view('posts.create');
    }

    public function store(Request $req){
        //validate
        $req-> validate([
            'title'=> ['required', 'string'],
            'body' => ['required'],
        ]);

        $post = Post::create([
            'title' => $req->title,
            'body' => $req->body,
            'user_id' => auth()->id(),
        ]);

        return redirect('/dashboard');
    }

}
