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

        if ($request->status === 'pending') {
            $query->where('is_verified', false);
        } elseif ($request->status === 'verified') {
            $query->where('is_verified', true);
        }

        // Pengajuan belum terverifikasi tampil lebih dulu, lalu terbaru di atas
        $companies = $query->orderBy('is_verified')->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $pendingCount = Company::where('is_verified', false)->count();

        return view('admin.companies.index', compact('companies', 'categories', 'pendingCount'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.companies.create', compact('categories'));
    }

    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();
        $data['is_verified'] = true;

        Company::create($data);

        return redirect()->route('admin.companies.index')
            ->with('status', 'Data perusahaan baru berhasil ditambahkan dan terverifikasi.');
    }

    public function edit(Company $company)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.companies.edit', compact('company', 'categories'));
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $data = $request->validated();
        $data['is_verified'] = $request->boolean('is_verified');

        $company->update($data);

        return redirect()->route('admin.companies.index')
            ->with('status', 'Data perusahaan berhasil diperbarui.');
    }

    public function verify(Company $company)
    {
        $company->update(['is_verified' => true]);

        return redirect()->route('admin.companies.index')
            ->with('status', "Perusahaan {$company->name} berhasil diverifikasi dan tayang di katalog publik.");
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