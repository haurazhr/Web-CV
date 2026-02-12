<?php

namespace App\Http\Controllers\Admin;

use App\Models\Education;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class EducationController extends Controller
{
  public function index()
  {
    $educations = Education::orderBy('order')->get();
    return view('admin.education.index', compact('educations'));
  }

public function store(Request $request)
{
    $data = $request->validate([
        'school' => 'required|string|max:255',
        'major'  => 'required|string|max:255',
        'logo'   => 'required|image',
        'order'  => 'nullable|integer',
    ]);

    $data['logo'] = $request->file('logo')->store('education','public');


    if (empty($data['order'])) {
        $data['order'] = Education::max('order') + 1 ?? 1;
    }

    Education::create($data);

    return redirect()
        ->back()
        ->with('success','Education added successfully.');
}


  public function update(Request $request, Education $education)
  {
    $data = $request->validate([
      'school' => 'required',
      'major'  => 'required',
      'logo'   => 'nullable|image',
      'order'  => 'nullable|integer'
    ]);

    if ($request->hasFile('logo')) {
      $data['logo'] = $request->file('logo')->store('education','public');
    }

    $education->update($data);
    return back()->with('success', 'Updated successfully');
  }

  public function destroy(Education $education)
  {
    $education->delete();
    return back()->with('success', 'Delete successfully');
  }
}
