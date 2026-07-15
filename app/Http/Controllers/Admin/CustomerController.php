<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('projects')->latest();

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_cc', 'like', "%{$keyword}%")
                  ->orWhere('nipnas', 'like', "%{$keyword}%");
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nipnas'    => ['required', 'string', 'max:20', 'unique:customers,nipnas'],
            'nama_cc'   => ['required', 'string', 'max:255'],
            'alamat'    => ['nullable', 'string'],
            'pic_name'  => ['nullable', 'string', 'max:100'],
            'pic_phone' => ['nullable', 'string', 'max:20'],
        ], [
            'nipnas.unique' => 'NIPNAS sudah terdaftar.',
        ]);

        Customer::create($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', "Pelanggan {$validated['nama_cc']} berhasil ditambahkan.");
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nipnas'    => ['required', 'string', 'max:20', "unique:customers,nipnas,{$customer->id}"],
            'nama_cc'   => ['required', 'string', 'max:255'],
            'alamat'    => ['nullable', 'string'],
            'pic_name'  => ['nullable', 'string', 'max:100'],
            'pic_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', "Data {$customer->nama_cc} berhasil diperbarui.");
    }

    public function destroy(Customer $customer)
    {
        if ($customer->projects()->count() > 0) {
            return back()->with('error', "Pelanggan {$customer->nama_cc} tidak bisa dihapus karena memiliki project aktif.");
        }

        $nama = $customer->nama_cc;
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', "Pelanggan {$nama} berhasil dihapus.");
    }
}