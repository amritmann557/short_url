<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Show list of companies
     */
    public function index()
    {
        return view('companies.index', [
            'companies' => Company::withCount('users')->get()
        ]);
    }

    /**
     * Show create company form
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store new company
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:companies,name',
        ]);

        Company::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company created successfully');
    }
}
