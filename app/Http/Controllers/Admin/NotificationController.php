<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */




    public function index()
    {
        $notifications = auth()->user()->notifications()
            ->with('user');
        $notifications = auth()->user()->notifications()
            ->with('activity')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Preparamos los datos para Alpine.js
        $notificationsData = $notifications->map(function ($notification) {
            return [
                'id' => $notification->id,
                'message' => $notification->message,
                'type' => $notification->type,
                'created_at' => $notification->created_at->toISOString(),
                'activity' => $notification->activity ? [
                    'name' => $notification->activity->task // Asegúrate que este campo exista
                ] : null
            ];
        });

        return view('admin.activities.notifications', [
            'notifications' => $notifications,
            'notifications_data' => $notificationsData
        ]);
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
    public function show(Notification $notification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {  try {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();
            notify()->info('Se ha eliminado corectamente!');
        return back()->with('success', 'Notificación eliminada correctamente');
    } catch (\Exception $e) {
        return back()->with('error', 'Error al eliminar la notificación');
    }}
}
