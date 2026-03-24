<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerStatusUpdate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('document', 'like', '%' . $request->search . '%');
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('Customers/Index', [
            'customers' => $customers,
            'filters' => $request->only(['search'])
        ]);
    }

    public function create()
    {
        return Inertia::render('Customers/Form', [
            'customer' => new Customer()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'document' => 'required|string|max:20|unique:customers',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'situation' => 'required|string'
        ]);

        $customer = Customer::create($validated);

        // Registro de log manual (início)
        CustomerStatusUpdate::create([
            'customer_id' => $customer->id,
            'new_situation' => $customer->situation,
            'reason' => 'Cadastro Inicial',
            'updated_by_user_id' => auth()->id(),
            'is_api_sync' => false,
        ]);

        return redirect()->route('customers.index')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function edit(Customer $customer)
    {
        return Inertia::render('Customers/Form', [
            'customer' => $customer
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'document' => 'required|string|max:20|unique:customers,document,' . $customer->id,
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'situation' => 'required|string'
        ]);

        $oldSituation = $customer->situation;
        $customer->update($validated);

        if ($oldSituation !== $customer->situation) {
            CustomerStatusUpdate::create([
                'customer_id' => $customer->id,
                'old_situation' => $oldSituation,
                'new_situation' => $customer->situation,
                'reason' => 'Alteração manual pelo usuário',
                'updated_by_user_id' => auth()->id(),
                'is_api_sync' => false,
            ]);
        }

        return redirect()->route('customers.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Cliente removido!');
    }
}
