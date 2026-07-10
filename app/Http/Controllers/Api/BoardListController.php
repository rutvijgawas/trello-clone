<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardList;
use Illuminate\Http\Request;

class BoardListController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'board_id' => 'required',
            'title' => 'required|max:255',
        ]);

        $list = BoardList::create([
            'board_id' => $request->board_id,
            'title' => $request->title,
        ]);

        return response()->json($list);
    }

    public function destroy(BoardList $list)
    {
        $list->delete();

        return response()->json([
            'message' => 'List deleted'
        ]);
    }
}