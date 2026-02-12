<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $about = About::first();
        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::first();

        // FOTO
        if ($request->field === 'photo') {
            if ($about->photo) {
                Storage::disk('public')->delete($about->photo);
            }

            $path = $request->file('photo')->store('about', 'public');
            $about->photo = $path;
        }
        // TEXT
        else {
            $about->{$request->field} = $request->value;
        }

        $about->save();
        return back()->with('success', 'Updated successfully');
    }
}
