<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobPostController extends Controller
{

    public function index() {}

    public function storeJob(Request $request)
    {
        // Validate and store the job post
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'min_salary' => 'required|numeric|min:0',
            'max_salary' => 'required|numeric|min:0|gte:min_salary',
            'type' => 'required|string|max:50',
            'last_date' => 'nullable|date',
            'requirements' => 'nullable|array',
            'requirements.*' => 'nullable|string|max:10',
            'apply_method' => 'nullable|string|max:255',
            'source' => 'required|string|max:255',


        ]);

        $validated['companie_id'] = Auth::user()->Companie->id;
        $jobpost = JobPost::create($validated);

        if ($request->has('requirements')) {
            foreach ($request->input('requirements') as $requirement) {
               
                $jobpost->requireds()->create(['name' => $requirement]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Job post created successfully.');
    }
}
