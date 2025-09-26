<?php

namespace App\Http\Controllers;

use App\Models\Companie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanieController extends Controller
{
    public function storeCompany(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',

        ]);

        // Handle file upload if a logo is provided
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $validatedData['logo'] = $logoPath;
        }

        // Associate the company with the authenticated user
        $validatedData['user_id'] = Auth::id();

        // Create the company record in the database
        Companie::create($validatedData);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Company profile created successfully!');
    }
}
