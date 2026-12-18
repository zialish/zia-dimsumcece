<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::orderByDesc('customer_id')->get();
        $registeredCustomers = User::whereRaw('LOWER(role) = ?', ['pelanggan'])
            ->withCount('orders')
            ->orderByDesc('id')
            ->get();

        return view('admin.customers.index', compact('customers', 'registeredCustomers'));
    }

    public function create(): View
    {
        return view('admin.customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:customers,email',
            'phone'      => 'required|string|max:20',
            'address'    => 'nullable|string',
        ]);

        Customer::create($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
        ]));

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function show(string $id): View
    {
        $customer = Customer::findOrFail($id);
        $user = User::where('email', $customer->email)->first();
        $orders = $user
            ? Order::with('orderDetails')->where('user_id', $user->id)->latest()->get()
            : collect();

        return view('admin.customers.show', compact('customer', 'user', 'orders'));
    }

    public function edit(string $id): View
    {
        $customer = Customer::findOrFail($id);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:customers,email,' . $customer->customer_id . ',customer_id',
            'phone'      => 'required|string|max:20',
            'address'    => 'nullable|string',
        ]);

        $customer->update($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
        ]));

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}
