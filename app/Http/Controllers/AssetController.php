<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Organization;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with('organization')->latest()->get();

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $organizations = Organization::orderBy('name')->get();

        return view('assets.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'asset_name' => 'required|string|max:255',
            'asset_type' => 'required|string|max:255',
            'asset_owner' => 'required|string|max:255',
            'criticality' => 'required|string|max:255',
        ]);

        Asset::create([
            'organization_id' => $request->organization_id,
            'asset_name' => $request->asset_name,
            'asset_type' => $request->asset_type,
            'asset_owner' => $request->asset_owner,
            'criticality' => $request->criticality,
        ]);

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }
}