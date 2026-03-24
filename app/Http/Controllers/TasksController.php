<?php

namespace App\Http\Controllers;

use App\Models\projects;
use App\Models\tasks;
use App\Http\Requests\StoretasksRequest;
use App\Http\Requests\UpdatetasksRequest;
use App\Services\TaskService;

class TasksController extends Controller
{
    public function __construct(private TaskService $taskService){}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoretasksRequest $request , projects $projects)
    {
        $this->taskService->create($projects, $request->validated());

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(tasks $tasks)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tasks $tasks)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetasksRequest $request, tasks $tasks)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tasks $tasks)
    {
        //
    }

    public function updateStatus(tasks $task, string $status)
    {
        $this->taskService->updateStatus($task, $status);

        return back();
    }
}
