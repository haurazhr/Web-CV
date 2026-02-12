<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $home = Home::firstOrCreate([]);
        return view('admin.home.index', compact('home'));
    }

    public function update(Request $request)
    {
        $home = Home::firstOrCreate([]);

        // IMAGE
        if ($request->field === 'profile_image') {

            if ($home->profile_image) {
                Storage::disk('public')->delete($home->profile_image);
            }

            $path = $request->file('profile_image')->store('home', 'public');
            $home->profile_image = $path;
        }

        // CV
        elseif ($request->field === 'cv_file') {

            if ($home->cv_file) {
                Storage::disk('public')->delete($home->cv_file);
            }

            $path = $request->file('cv_file')->store('home', 'public');
            $home->cv_file = $path;
        }

        // TEXT FIELD
        else {
            $home->{$request->field} = $request->value;
        }

        $home->save();

        return back()->with('success', 'Updated successfully');
    }
}
