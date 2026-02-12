<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::orderBy('order')->get();
        return view('admin.language.index', compact('languages'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name'  => 'required',
        'level' => 'required|integer|min:0|max:100',
        'order' => 'nullable|integer',
    ]);


    $data['order'] ??= Language::max('order') + 1;

    Language::create($data);

    return back()->with('success', 'Created successfully');
}

    public function update(Request $request, Language $language)
{
    $data = $request->validate([
        'name'  => 'required',
        'level' => 'required|integer|min:0|max:100',
        'order' => 'nullable|integer',
    ]);

    $data['order'] ??= $language->order;

    $language->update($data);
    return back()->with('success', 'Updated successfully');
}

    public function destroy(Language $language)
    {
        $language->delete();
        return back()->with('success', 'Deleted successfully');
    }
}

