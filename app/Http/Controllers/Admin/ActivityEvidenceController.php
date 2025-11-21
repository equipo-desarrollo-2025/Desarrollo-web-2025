<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityEvidence;
use Illuminate\Http\Request;

class ActivityEvidenceController extends Controller
{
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
    public function store(Request $request, Activity $activity)
    {
        $request->validate([
            'evidence' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif|max:5120'
        ]);

        try 
            $file = $request->file('evidence');
            $path = $file->store('evidencias/' . $activity->id, 'public');

            $activity->addEvidence(
                $path,
                $file->getClientOriginalName(),
                $file->getMimeType()
            );

            return back()->with('success', 'Evidencia subida correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al subir evidencia: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ActivityEvidence $activityEvidence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ActivityEvidence $activityEvidence)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ActivityEvidence $activityEvidence)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ActivityEvidence $activityEvidence, Activity $activity, $index)
    {

        try {
            if ($activity->removeEvidence($index)) {
                   notify()->info('Se eliminó!');
                return back()->with('success', 'Evidencia eliminada correctamente');
            }
            return back()->with('error', 'No se pudo eliminar la evidencia');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar evidencia: ' . $e->getMessage());
        }
    }
}

