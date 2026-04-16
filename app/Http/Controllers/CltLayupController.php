<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCltLayupRequest;
use App\Http\Requests\UpdateCltLayupRequest;
use App\Models\CltLayup;
use App\Models\Supplier;

class CltLayupController extends Controller
{
    public function create(Supplier $supplier)
    {
        return view('layups.create', compact('supplier'));
    }

    public function store(StoreCltLayupRequest $request, Supplier $supplier)
    {
        $supplier->layups()->create($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup created successfully.');
    }

    public function edit(Supplier $supplier, CltLayup $layup)
    {
        return view('layups.edit', compact('supplier', 'layup'));
    }

    public function update(UpdateCltLayupRequest $request, Supplier $supplier, CltLayup $layup)
    {
        $layup->update($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup)
    {
        $layup->delete();

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup deleted successfully.');
    }
}
