<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reports = Report::all();

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Report::create([
            'user_id' => 1,
            "title" => $request->title,
            'description' => $request->description
        ]);

        return redirect('/reports');
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
{
    $report->update([
        'title' => $request->title,
        'description' => $request->description
    ]);

    return redirect('/reports');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        $report->comments()->delete();
        $report->delete();
        
        return redirect('/reports');
        
    }
}
