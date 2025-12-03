<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FeatureController extends Controller
{
    public function index()
    {
        Gate::authorize('admin-access');
        
        $features = Feature::all();
        
        return view('admin.features.index', compact('features'));
    }

    public function update(Request $request, Feature $feature)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $feature->update($validated);
        
        return back()->with('success', 'Status fitur diperbarui');
    }
}