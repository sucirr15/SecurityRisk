<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\Vulnerability;
use Illuminate\Http\Request;

class EvidenceController extends Controller
{
    public function index()
    {
        $evidences = Evidence::with('vulnerability.asset.organization')->latest()->get();

        return view('evidences.index', compact('evidences'));
    }

    public function create()
    {
        $vulnerabilities = Vulnerability::with('asset.organization')->latest()->get();

        return view('evidences.create', compact('vulnerabilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vulnerability_id' => 'required|exists:vulnerabilities,id',
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $filePath = $request->file('file')->store('evidences', 'public');

        Evidence::create([
            'vulnerability_id' => $request->vulnerability_id,
            'title' => $request->title,
            'file_path' => $filePath,
        ]);

        return redirect()->route('evidences.index')->with('success', 'Evidence uploaded successfully.');
    }
}