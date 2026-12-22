<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Iluminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class TablesController extends Controller
{
    public function index()
    {
        $tables = Tables::all();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tables,code',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        Tables::create($request->only(['name', 'code', 'status']));

        return redirect()->route('admin.tables.index')->with('success', 'Table created successfully.');
    }

    public function edit(Tables $table)
    {
        return view('admin.tables.form', compact('table'));
    }

    public function update(Request $request, Tables $table)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:tables,code,' . $table->id,
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $table->update($request->only(['name', 'code', 'status']));

        return redirect()->route('admin.tables.index')->with('success', 'Table updated successfully.');
    }

    public function destroy(Tables $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Table deleted successfully.');
    }



}
