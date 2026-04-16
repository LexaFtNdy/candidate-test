<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierRepositoryInterface $supplierRepo
    ) {}

    public function index(Request $request)
    {
        $suppliers = $this->supplierRepo->paginate(
            perPage: 15,
            search: $request->query('search')
        );

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        Gate::authorize('create', Supplier::class);
        return view('suppliers.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        Gate::authorize('create', Supplier::class);
        $this->supplierRepo->create($request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        $supplier = $this->supplierRepo->findWithRelations($supplier->id);

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        $this->supplierRepo->update($supplier, $request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        Gate::authorize('delete', $supplier);
        $this->supplierRepo->delete($supplier);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
