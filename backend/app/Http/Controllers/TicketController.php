<?php

namespace App\Http\Controllers;

use App\Events\UsersAssignedToTicket;
use Illuminate\Http\JsonResponse;
use App\Models\{User, Board, Ticket};
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\{AssignRequest, StoreTicketRequest, UpdateTicketRequest};

class TicketController extends Controller
{
    use AuthorizesRequests;

    public function store(StoreTicketRequest $request): JsonResponse
    {
        $board = Board::with('project')->findOrFail($request->validated('board_id'));

        $this->authorize('create', [Ticket::class, $board]);

        $ticket = Ticket::create([
            ...$request->validated(),
            'creator_id' => $request->user()->id,
        ]);

        return response()->json([
            'data' => $ticket->toResource(),
        ], 201);
    }

    public function show(Ticket $ticket): JsonResponse
    {
        $ticket->load(['board', 'board.project', 'members']);

        $this->authorize('view', $ticket);

        return response()->json([
            'data' => $ticket->toResource(),
        ]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        $this->authorize('update', [Ticket::class, $ticket]);

        $ticket->update($request->validated());

        return response()->json([
            'data' => $ticket->toResource(),
        ]);
    }

    public function destroy(Ticket $ticket): JsonResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->members()->detach();

        $ticket->delete();

        return response()->json([
            'message' => 'Ticket deleted successfully.'
        ]);
    }

    public function assign(AssignRequest $request, Ticket $ticket): JsonResponse
    {
        $this->authorize('assign', $ticket);

        $memberIds = $request->validated('members');

        $ticket->members()->sync($memberIds);

        $users = User::whereIn('id', $memberIds)->select('email')->get();

        UsersAssignedToTicket::dispatch($ticket, $users);

        return response()->json([
            'message' => 'Members assigned successfully.',
        ]);
    }
}
