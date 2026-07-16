<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Organization;
use App\Models\Vulnerability;

class DashboardController extends Controller
{
    public function index()
    {
        $organizations = Organization::count();
        $assets = Asset::count();
        $vulnerabilities = Vulnerability::count();
        $criticalRisks = Vulnerability::where('risk_level', 'Critical')->count();

        $criticalCount = Vulnerability::where('risk_level', 'Critical')->count();
        $highCount = Vulnerability::where('risk_level', 'High')->count();
        $mediumCount = Vulnerability::where('risk_level', 'Medium')->count();
        $lowCount = Vulnerability::where('risk_level', 'Low')->count();

        $orgLabels = Organization::pluck('name');
        $orgCounts = Organization::withCount('assets')->get()->pluck('assets_count');

        return view('dashboard', compact(
            'organizations',
            'assets',
            'vulnerabilities',
            'criticalRisks',
            'criticalCount',
            'highCount',
            'mediumCount',
            'lowCount',
            'orgLabels',
            'orgCounts'
        ));
    }
}