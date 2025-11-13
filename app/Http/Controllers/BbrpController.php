<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BbrpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Query Builder Method: Select all data from bbrp table in kuliah_wf_2025 database
            $data = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->get();
            
            return view('bbrp.index', compact('data'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bbrp.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Query Builder Method: Insert new record
            $id = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->insertGetId([
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return redirect()->route('bbrp.show', $id)->with('success', 'Data berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            // Query Builder Method: Select single record with WHERE condition
            $item = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
                ->where('id', $id)
                ->first();
            
            if (!$item) {
                return redirect()->route('bbrp.index')->with('error', 'Data tidak ditemukan!');
            }
            
            return view('bbrp.show', compact('item'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $item = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
                ->where('id', $id)
                ->first();
            
            if (!$item) {
                return redirect()->route('bbrp.index')->with('error', 'Data tidak ditemukan!');
            }
            
            return view('bbrp.edit', compact('item'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Query Builder Method: Update record
            $affected = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
                ->where('id', $id)
                ->update([
                    'nama' => $request->nama,
                    'deskripsi' => $request->deskripsi,
                    'updated_at' => now()
                ]);
            
            if ($affected > 0) {
                return redirect()->route('bbrp.show', $id)->with('success', 'Data berhasil diupdate!');
            } else {
                return back()->with('warning', 'Tidak ada perubahan data.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Query Builder Method: Delete record
            $deleted = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
                ->where('id', $id)
                ->delete();
            
            if ($deleted > 0) {
                return redirect()->route('bbrp.index')->with('success', 'Data berhasil dihapus!');
            } else {
                return back()->with('error', 'Data tidak ditemukan!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Example: Using Raw Query
     */
    public function rawQueryExample()
    {
        // Raw Query Method
        $data = DB::select('SELECT * FROM kuliah_wf_2025.bbrp');
        
        // Raw Query with parameters
        $dataWithParam = DB::select('SELECT * FROM kuliah_wf_2025.bbrp WHERE id = ?', [1]);
        
        return response()->json([
            'all_data' => $data,
            'filtered_data' => $dataWithParam
        ]);
    }

    /**
     * Example: Advanced Query Builder
     */
    public function advancedQueryExample()
    {
        // Count records
        $count = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->count();
        
        // Paginate results
        $paginated = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')->paginate(10);
        
        // Select specific columns
        $specificColumns = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
            ->select('id', 'nama')
            ->get();
        
        // Multiple conditions
        $multipleWhere = DB::connection('mysql')->table('kuliah_wf_2025.bbrp')
            ->where('nama', 'like', '%test%')
            ->where('id', '>', 5)
            ->get();
        
        return response()->json([
            'count' => $count,
            'paginated' => $paginated,
            'specific_columns' => $specificColumns,
            'filtered' => $multipleWhere
        ]);
    }
}
