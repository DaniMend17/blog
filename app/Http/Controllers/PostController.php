<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = [
            ['title' => 'Post 1', 'content' => 'Contenido post 1'],
            ['title' => 'Post 2', 'content' => 'Contenido post 2'],
            ['title' => 'Post 3', 'content' => 'Contenido post 3']
        ];
        $valor = 5;
        return view('posts.index', compact('posts', 'valor'));
    }
    public function create()
    {
        return view('posts.create');
    }
    public function store()
    {
        return 'store';
    }
    public function show($post)
    {
        return view('posts.show', compact('post'));
        // return view('posts.show', [
        //     'post' => $post
        // ]);
    }
    public function edit($post)
    {
        return view('posts.edit');
    }
    public function update($post)
    {
        return "update";
    }
    public function destroy($post)
    {
        return "destroy";
    }
}
