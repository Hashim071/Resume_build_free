<?php

namespace App\Http\Controllers\Admin\Template;

use App\Models\Region;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Template::with('region')->latest()->paginate(9);
        return view('admin.template.all_template', compact('templates'));
    }

    /**
     * Show the form for creating a new template
     */
    public function create()
    {
        $regions = Region::where('status', 'active')->get();
        return view('admin.template.create', compact('regions'));
    }

    /**
     * Store a newly created template
     */
    public function store(Request $request)
    {
        $request->validate([
            'region_id' => 'required|exists:regions,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'html'      => 'nullable|string',
            'css'       => 'nullable|string',
            'status'    => 'required|in:active,inactive',
        ]);


        $data = $request->only(['region_id', 'html', 'css', 'status']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('templates', 'public');
        }

        Template::create($data);

        return redirect()->route('templates.index')->with('success', 'Template created successfully.');
    }



    public function edit(Template $template)
    {
        $regions = Region::where('status', 'active')->get();
        return view('admin.template.edit', compact('template', 'regions'));
    }

    /**
     * Update the template
     */
    public function update(Request $request, Template $template)
    {
        $request->validate([
            'region_id' => 'required|exists:regions,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'html'      => 'nullable|string',
            'css'       => 'nullable|string',
            'status'    => 'required|in:active,inactive',
        ]);

        $data = $request->only(['region_id', 'html', 'css', 'status']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('templates', 'public');
        }

        $template->update($data);

        return redirect()->route('templates.index')->with('success', 'Template updated successfully.');
    }


    /**
     * Change status of a template (active/inactive)
     */
    public function changeStatus(Template $template)
    {
        $template->status = $template->status === 'active' ? 'inactive' : 'active';
        $template->save();

        return redirect()->route('templates.index')->with('success', 'Template status updated successfully.');
    }

    /**
     * Remove the template
     */
    public function destroy(Template $template)
    {
        $template->delete();
        return redirect()->route('templates.index')->with('success', 'Template deleted successfully.');
    }
}
