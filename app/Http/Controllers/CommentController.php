<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Report;

class CommentController extends Controller
{
    public function store(Request $request, Report $report)
    {
        Comment::create([
            'report_id' => $report->id,
            'user_id' => 1,
            'comment' => $request->comment
        ]);

        return redirect('/reports/' . $report->id);
    }
}