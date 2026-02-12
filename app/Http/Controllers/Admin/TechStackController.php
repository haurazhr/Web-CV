<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TechStack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TechStackController extends Controller
{
    public function index()
    {
        $techs = TechStack::orderBy('order')->get();
        return view('admin.tech.index', compact('techs'));
    }

    public function create()
    {
        return view('admin.tech.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required',
        'category' => 'required',
        'icon' => 'required|image',
        'order' => 'nullable|integer',
    ]);

    $data['icon'] = $request->file('icon')->store('tech', 'public');


    if (empty($data['order'])) {
        $data['order'] = TechStack::max('order') + 1 ?? 1;
    }

    TechStack::create($data);

    return redirect()
        ->route('admin.tech.index')
        ->with('success','Tech successfully added.');
}



    public function destroy(TechStack $tech)
    {
        Storage::disk('public')->delete($tech->icon);
        $tech->delete();

        return back()->with('success','Tech deleted successfully.');

    }
}
