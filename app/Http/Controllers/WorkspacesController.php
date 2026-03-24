<?php

namespace App\Http\Controllers;

use App\Models\workspaces;
use App\Http\Requests\StoreworkspacesRequest;
use App\Http\Requests\UpdateworkspacesRequest;
use App\Services\WorkspaceService;
use Inertia\Inertia;

class WorkspacesController extends Controller
{
    public function __construct(private WorkspaceService $workspaceService){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workspaces = auth()->user()
        ->workspaces()
        ->with('owner')
        ->withCount('projects')
        ->latest()
        ->get();

        return Inertia::render('Workspaces/Index', compact('workspaces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreworkspacesRequest $request)
    {
        $this->workspaceService->create($request->validated(), auth()->id());

        return redirect()->route('workspaces.index')->with('success', 'Workspace created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(workspaces $workspaces)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(workspaces $workspaces)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateworkspacesRequest $request, workspaces $workspaces)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(workspaces $workspaces)
    {
        //
    }
}
