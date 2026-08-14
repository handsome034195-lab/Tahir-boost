<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'average_time' => 'required',
            'min_order' => 'required|integer',
            'max_order' => 'required|integer',
            'status' => 'required',
        ]);

        Service::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'average_time' => $request->average_time,
            'min_order' => $request->min_order,
            'max_order' => $request->max_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service added successfully.');
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);

        return view('services.show', compact('service'));
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view('services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'average_time' => 'required',
            'min_order' => 'required|integer',
            'max_order' => 'required|integer',
            'status' => 'required',
        ]);

        $service = Service::findOrFail($id);

        $service->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'average_time' => $request->average_time,
            'min_order' => $request->min_order,
            'max_order' => $request->max_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
