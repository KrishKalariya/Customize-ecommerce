<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomizationOption;
use Illuminate\Http\Request;

class CustomizationController extends Controller
{
    public function index()
    {
        $options = CustomizationOption::latest()->paginate(10);
        return view('admin.customizations.index', compact('options'));
    }

    public function create()
    {
        return view('admin.customizations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:size,color,material,other',
            'values' => 'required|string',
            'price_modifier' => 'required|numeric|min:0',
        ]);

        CustomizationOption::create([
            'name' => $request->name,
            'type' => $request->type,
            'values' => array_map('trim', explode(',', $request->values)),
            'price_modifier' => $request->price_modifier,
        ]);

        return redirect()->route('admin.customizations.index')->with('success', 'Customization option created!');
    }

    public function edit(CustomizationOption $customization)
    {
        return view('admin.customizations.edit', compact('customization'));
    }

    public function update(Request $request, CustomizationOption $customization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:size,color,material,other',
            'values' => 'required|string',
            'price_modifier' => 'required|numeric|min:0',
        ]);

        $customization->update([
            'name' => $request->name,
            'type' => $request->type,
            'values' => array_map('trim', explode(',', $request->values)),
            'price_modifier' => $request->price_modifier,
        ]);

        return redirect()->route('admin.customizations.index')->with('success', 'Customization option updated!');
    }

    public function destroy(CustomizationOption $customization)
    {
        $customization->delete();
        return redirect()->route('admin.customizations.index')->with('success', 'Customization option deleted!');
    }
}
