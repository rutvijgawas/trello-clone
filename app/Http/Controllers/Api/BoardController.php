<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()
                ->boards()
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        $board = Board::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($board);
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return response()->json([
            'message' => 'Board deleted'
        ]);
    }

    public function show(Board $board)
    {
        return response()->json([
            'board' => $board,
            'lists' => $board->lists,
        ]);
    }
}