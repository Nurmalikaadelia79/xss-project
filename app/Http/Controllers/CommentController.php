<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $comments = session()->get('comments', []);

        return view('comments.index', compact('comments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:500'
        ]);

        $cleanComment = strip_tags($request->comment);

        $comments = session()->get('comments', []);
        $comments[] = $cleanComment;

        session()->put('comments', $comments);

        return redirect('/comments');
    }
}