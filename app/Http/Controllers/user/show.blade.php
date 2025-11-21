<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\WorkPlan;
use Illuminate\Http\Request;

class WorkPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(WorkPlan $workPlan)
    {
        // Actividades en revisión con paginación
        $activities = $workPlan->activities()
            ->where('status', 'UNDER_REVIEW')
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('work-plans.show', compact('workPlan', 'activities'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkPlan $workPlan)
    {
        // Actividades en revisión con paginación
        $activities = $workPlan->activities()
            ->where('status', 'UNDER_REVIEW')
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('work-plans.show', compact('workPlan', 'activities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkPlan $workPlan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkPlan $workPlan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkPlan $workPlan)
    {
        //
    }
}
