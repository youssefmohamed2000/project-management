<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreBoardRequest;
use App\Http\Requests\UpdateBoardRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BoardController extends Controller
{
    use AuthorizesRequests;

    public function store(StoreBoardRequest $request): JsonResponse
    {
        $project = Project::findOrFail($request->validated('project_id'));

        $this->authorize('create', [Board::class, $project]);

        $board = Board::create($request->validated());

        return response()->json([
            'data' => $board->toResource()
        ], 201);
    }

    public function update(UpdateBoardRequest $request, Board $board): JsonResponse
    {
        $board->load('project');

        $this->authorize('update', $board);

        $board->update($request->validated());

        return response()->json([
            'data' => $board->toResource()
        ]);
    }

    public function destroy(Board $board, Request $request): JsonResponse
    {
        $board->load('project');

        $this->authorize('delete', $board);

        $board->delete();

        return response()->json([
            'message' => 'Board deleted successfully.'
        ]);
    }
}
