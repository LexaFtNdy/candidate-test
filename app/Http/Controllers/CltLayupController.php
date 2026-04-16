<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCltLayupRequest;
use App\Http\Requests\UpdateCltLayupRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Support\Facades\Gate;

class CltLayupController extends Controller
{
    public function create(Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        return view('layups.create', compact('supplier'));
    }

    public function store(StoreCltLayupRequest $request, Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        $supplier->layups()->create($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup created successfully.');
    }

    public function edit(Supplier $supplier, CltLayup $layup)
    {
        Gate::authorize('update', $supplier);
        return view('layups.edit', compact('supplier', 'layup'));
    }

    public function update(UpdateCltLayupRequest $request, Supplier $supplier, CltLayup $layup)
    {
        Gate::authorize('update', $supplier);
        $layup->update($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup)
    {
        Gate::authorize('update', $supplier);
        $layup->delete();

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Layup deleted successfully.');
    }
}
