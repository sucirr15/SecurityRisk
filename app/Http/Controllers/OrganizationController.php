<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::latest()->get();

        return view('organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('organizations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'business_sector' => 'required|string|max:255',
            'employee_count' => 'required|integer|min:1',
            'system_type' => 'required|string|max:255',
        ]);

        $employeeCount = (int) $request->employee_count;
        $systemType = strtolower($request->system_type);

        $exposureLevel = 'Low';

        if ($employeeCount >= 200 || in_array($systemType, ['cloud', 'web'])) {
            $exposureLevel = 'High';
        } elseif ($employeeCount >= 50) {
            $exposureLevel = 'Medium';
        }

        Organization::create([
            'name' => $request->name,
            'business_sector' => $request->business_sector,
            'employee_count' => $request->employee_count,
            'system_type' => $request->system_type,
            'exposure_level' => $exposureLevel,
        ]);

        return redirect()->route('organizations.index')->with('success', 'Organization created successfully.');
    }

    public function edit(Organization $organization)
    {
        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'business_sector' => 'required|string|max:255',
            'employee_count' => 'required|integer|min:1',
            'system_type' => 'required|string|max:255',
        ]);

        $employeeCount = (int) $request->employee_count;
        $systemType = strtolower($request->system_type);

        $exposureLevel = 'Low';

        if ($employeeCount >= 200 || in_array($systemType, ['cloud', 'web'])) {
            $exposureLevel = 'High';
        } elseif ($employeeCount >= 50) {
            $exposureLevel = 'Medium';
        }

        $organization->update([
            'name' => $request->name,
            'business_sector' => $request->business_sector,
            'employee_count' => $request->employee_count,
            'system_type' => $request->system_type,
            'exposure_level' => $exposureLevel,
        ]);

        return redirect()->route('organizations.index')->with('success', 'Organization updated successfully.');
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()->route('organizations.index')->with('success', 'Organization deleted successfully.');
    }
}