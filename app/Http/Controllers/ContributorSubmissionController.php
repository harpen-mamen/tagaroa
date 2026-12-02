<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\ContributorSubmission;
use Illuminate\Http\Request;

class ContributorSubmissionController extends Controller
{
    public function create()
    {
        return view('submit', ['formats' => ContentFormat::whereIn('slug', ['opini', 'artikel-ilmiah'])->where('is_active', true)->orderByRaw("CASE WHEN slug = 'opini' THEN 0 ELSE 1 END")->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['content_format_id' => ['required', 'exists:content_formats,id'], 'contributor_name' => ['required', 'string', 'max:120'], 'contributor_email' => ['required', 'email', 'max:190'], 'title' => ['required', 'string', 'max:220'], 'body' => ['required', 'string', 'min:200', 'max:50000'], 'consent' => ['accepted']]);
        abort_unless(ContentFormat::whereKey($data['content_format_id'])->whereIn('slug', ['opini', 'artikel-ilmiah'])->where('is_active', true)->exists(), 422);
        unset($data['consent']);
        ContributorSubmission::create($data + ['category_id' => Category::where('slug', 'suara')->value('id'), 'consented_at' => now(), 'status' => 'received']);

        return back()->with('success', 'Tulisan diterima dan akan melalui pemeriksaan redaksi.');
    }
}
