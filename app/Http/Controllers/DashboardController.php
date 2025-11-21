<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Spatie\Permission\Traits\HasRoles;

class DashboardController extends Controller
{
    use AuthorizesRequests;
    use HasRoles;

    // Método que coincide con tu ruta
    public function index(Request $request)
    {

        $search= $request->search;
       
        $activities = Activity::where('status', 'FINISHED', 'UNDER_REVIEW', 'DRAFT')
            ->when($search !== null, function ($query) use ($search)
           // ->when($request->search, function ($query, $search)
            {
                $query->where('task', 'like', "%{$search}%");
            })
            ->orderBy('start_date', 'desc')
            ->paginate(3);

       

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.activities_list', compact('activities'))->render()
            ]);
        }

        return view('dashboard', compact('activities'));
    }
}

