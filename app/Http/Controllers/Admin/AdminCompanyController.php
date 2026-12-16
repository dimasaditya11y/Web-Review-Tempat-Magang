<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;

class AdminCompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with('category')->withCount('reviews');

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('city', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Urutkan terbaru di atas agar pengajuan perusahaan baru mudah ditinjau Admin
        $companies = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.companies.index', compact('companies', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.companies.create', compact('categories'));
    }

    public function store(StoreCompanyRequest $request)
    {
        Company::create($request->validated());

        return redirect()->route('admin.companies.index')
            ->with('status', 'Data perusahaan baru berhasil ditambahkan.');
    }

    public function edit(Company $company)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.companies.edit', compact('company', 'categories'));
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company->update($request->validated());

        return redirect()->route('admin.companies.index')
            ->with('status', 'Data perusahaan berhasil diperbarui dan diverifikasi.');
    }

    public function destroy(Company $company)
    {
        if ($company->reviews()->exists()) {
            return back()->with('error', 'Perusahaan tidak dapat dihapus karena sudah memiliki ulasan magang.');
        }

        $company->delete();

        return redirect()->route('admin.companies.index')
            ->with('status', 'Data perusahaan berhasil dihapus.');
    }
}