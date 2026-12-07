<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'post_id' => 'required|integer',
        ]);

        $comment = new \App\Models\Comment();
        $comment->text = $request->text;
        $comment->post_id = $request->post_id;
        $comment->save();

        return response()->json([
            'message' => 'success',
            'data' => $comment
        ], 201);
    }
}
