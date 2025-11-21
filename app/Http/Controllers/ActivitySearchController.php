<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivitySearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');

        $activities = Activity::where('status', 'UNDER_REVIEW', 'FINISHED')
            ->where(function ($q) use ($query) {
                $q->where('task', 'like', "%{$query}%")
                    ->orWhere('goal', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'task', 'goal']);

        return view('partials.search-results', compact('activities'));
    }
}
