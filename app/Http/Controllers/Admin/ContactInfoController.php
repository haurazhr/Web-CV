<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;

class ContactInfoController extends Controller
{

    public function index()
    {
        $contacts = ContactInfo::orderBy('order')->get();
        return view('admin.contact-info.index', compact('contacts'));
    }


    public function create()
    {
        if (ContactInfo::count() >= 4) {
            return redirect()
                ->route('admin.contact-info.index')
                ->with('success', 'Maximum 4 contacts allowed');
        }

        return view('admin.contact-info.create');
    }

 
    public function store(Request $request)
{
    if (ContactInfo::count() >= 4) {
        return back()->with('success', 'Maximum 4 contacts allowed');
    }

    $request->validate([
        'icon'  => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
        'label' => 'required|string',
        'value' => 'required|string',
        'extra' => 'nullable|string',
        'order' => 'nullable|integer'
    ]);

    // Upload icon
    $file = $request->file('icon');
    $filename = time().'_'.$file->getClientOriginalName();

    $file->move(public_path('assets/icons'), $filename);

    ContactInfo::create([
        'icon'  => $filename,
        'label' => $request->label,
        'value' => $request->value,
        'extra' => $request->extra,
        'order' => $request->order ?? (ContactInfo::max('order') + 1 ?? 1),
    ]);

    return redirect()
        ->route('admin.contact-info.index')
        ->with('success', 'Contact created successfully');
}



    public function destroy(ContactInfo $contact_info)
    {
        $contact_info->delete();

        return redirect()
            ->route('admin.contact-info.index')
            ->with('success', 'Contact deleted successfully');
    }
}
