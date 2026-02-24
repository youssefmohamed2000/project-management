<?php

namespace App\Http\Controllers;

use App\Events\UsersAssignedToProject;
use App\Models\Project;
use App\Http\Requests\AssignRequest;
use App\Http\Resources\ProjectResource;
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\{StoreProjectRequest, UpdateProjectRequest};

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => ProjectResource::collection($request->user()->projects()->get())
        ]);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $request->user()->projects()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id
        ]);

        return response()->json([
            'data' => $project->toResource()
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $project->load(['boards', 'boards.tickets']);

        return response()->json([
            'data' => $project->toResource()
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return response()->json([
            'data' => $project->toResource()
        ]);
    }

    public function destroy(Project $project, Request $request): JsonResponse
    {
        $this->authorize('delete', $project);

        $project->members()->detach();

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully.'
        ]);
    }

    public function assign(AssignRequest $request, Project $project): JsonResponse
    {
        $this->authorize('assign', $project);

        $project->members()->sync($request->validated('members'));

        UsersAssignedToProject::dispatch($project, $request->validated('members'));

        return response()->json([
            'message' => 'Members assigned successfully.',
        ]);
    }
}
