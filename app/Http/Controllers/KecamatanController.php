<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\AdministrativeRegion;
use App\Models\Transceiver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KecamatanController extends Controller
{
    /**
     *  ENHANCED INDEX WITH ADVANCED SEARCH & FILTERS
     */
    public function index(Request $request)
{
    try {
        //  BUILD QUERY WITH RELATIONSHIPS AND COUNTS
        $query = Kecamatan::withCount(['administrativeRegions', 'transceivers']);
            
            //  GLOBAL SEARCH
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where('name', 'LIKE', "%{$searchTerm}%");
            }
            
            //  SORTING
            $sortColumn = $request->get('sort', 'name');
            $sortDirection = $request->get('direction', 'asc');
            
            switch ($sortColumn) {
                case 'name':
                    $query->orderBy('name', $sortDirection);
                    break;
                case 'created_at':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'regions_count':
                    $query->orderBy('administrative_regions_count', 'desc');
                    break;
                case 'bts_count':
                    $query->orderBy('transceivers_count', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
            
            //  PAGINATION
            $perPage = $request->get('per_page', 10);
            $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
            
            $kecamatans = $query->paginate($perPage);

              //  TAMBAHKAN VARIABEL UNTUK STATS CARDS
            $totalKecamatans = Kecamatan::count();
            $totalVillages = AdministrativeRegion::count();
            $totalBts = Transceiver::count();

            return view('kecamatan.index', compact(
            'kecamatans',
            'totalKecamatans',
            'totalVillages',
            'totalBts'
        ));

            
            //  ADD COUNTS TO EACH KECAMATAN
            $kecamatans->getCollection()->transform(function ($kecamatan) {
                // Get counts if not already loaded
                if (!isset($kecamatan->administrative_regions_count)) {
                    $kecamatan->administrative_regions_count = $kecamatan->administrativeRegions()->count();
                }
                if (!isset($kecamatan->transceivers_count)) {
                    $kecamatan->transceivers_count = $kecamatan->transceivers()->count();
                }
                return $kecamatan;
            });
            
            return view('kecamatan.index', compact('kecamatans'));
            
        } catch (\Exception $e) {
            Log::error('Error in KecamatanController@index: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
        }
    }

    /**
     *  SHOW SINGLE KECAMATAN WITH ADMINISTRATIVE REGIONS
     */
    public function show(Request $request, Kecamatan $kecamatan)
    {
        try {
            // � LOAD RELATIONSHIPS WITH COUNTS
            $kecamatan->loadCount(['administrativeRegions', 'transceivers'])
                     ->load(['administrativeRegions.transceivers', 'transceivers.administrativeRegion']);
            
            return view('kecamatan.show', compact('kecamatan'));
            
        } catch (\Exception $e) {
            Log::error('Error in KecamatanController@show: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
        }
    }

    /**
     *  SHOW CREATE FORM
     */
    public function create()
    {
        return view('kecamatan.create');
    }

    /**
     *  STORE NEW KECAMATAN
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:kecamatans,name',
                'description' => 'nullable|string',
            ]);
            
            $kecamatan = Kecamatan::create($validated);
            
            Log::info('New kecamatan created by MukarramLuthfiAlManfaluti', [
                'id' => $kecamatan->id,
                'name' => $kecamatan->name,
                'timestamp' => now()->toDateTimeString()
            ]);
            
            return redirect()->route('kecamatan.index')
                           ->with('success', 'Kecamatan berhasil ditambahkan!');
                           
        } catch (\Exception $e) {
            Log::error('Create kecamatan error: ' . $e->getMessage());
            
            return back()->withInput()
                        ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    /**
     *  SHOW EDIT FORM
     */
    public function edit(Kecamatan $kecamatan)
    {
        return view('kecamatan.edit', compact('kecamatan'));
    }

    /**
     *  UPDATE KECAMATAN
     */
    public function update(Request $request, Kecamatan $kecamatan)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:kecamatans,name,' . $kecamatan->id,
                'description' => 'nullable|string',
            ]);
            
            $kecamatan->update($validated);
            
            Log::info('Kecamatan updated by MukarramLuthfiAlManfaluti', [
                'id' => $kecamatan->id,
                'name' => $kecamatan->name,
                'timestamp' => now()->toDateTimeString()
            ]);
            
            return redirect()->route('kecamatan.index')
                           ->with('success', 'Kecamatan berhasil diperbarui!');
                           
        } catch (\Exception $e) {
            Log::error('Update kecamatan error: ' . $e->getMessage());
            
            return back()->withInput()
                        ->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     *  DELETE KECAMATAN
     */
    public function destroy(Kecamatan $kecamatan)
    {
        try {
            $name = $kecamatan->name;
            
            // Check if kecamatan has related data
            $regionsCount = $kecamatan->administrativeRegions()->count();
            $btsCount = $kecamatan->transceivers()->count();
            
            if ($regionsCount > 0 || $btsCount > 0) {
                return back()->with('error', "Tidak dapat menghapus kecamatan '{$name}' karena masih memiliki {$regionsCount} desa/kelurahan dan {$btsCount} BTS.");
            }
            
            $kecamatan->delete();
            
            Log::info('Kecamatan deleted by MukarramLuthfiAlManfaluti', [
                'name' => $name,
                'timestamp' => now()->toDateTimeString()
            ]);
            
            return redirect()->route('kecamatan.index')
                           ->with('success', "Kecamatan '{$name}' berhasil dihapus!");
                           
        } catch (\Exception $e) {
            Log::error('Delete kecamatan error: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }

    /**
     *  EXCEL EXPORT (BASIC IMPLEMENTATION)
     */
    public function exportExcel(Request $request)
    {
        try {
            $query = Kecamatan::withCount(['administrativeRegions', 'transceivers']);
            
            // Apply filters if present
            $query = $this->applyFilters($query, $request);
            
            $kecamatans = $query->get();
            
            // Simple CSV export
            $filename = 'kecamatan-data-' . now()->format('Y-m-d-H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];
            
            $callback = function() use ($kecamatans) {
                $file = fopen('php://output', 'w');
                
                // Header
                fputcsv($file, [
                    'No', 'Nama Kecamatan', 'Jumlah Desa/Kelurahan', 
                    'Jumlah BTS', 'Status', 'Tanggal Dibuat'
                ]);
                
                // Data
                foreach ($kecamatans as $index => $kecamatan) {
                    $status = ($kecamatan->transceivers_count > 0) ? 'Aktif' : 'Kosong';
                    
                    fputcsv($file, [
                        $index + 1,
                        $kecamatan->name,
                        $kecamatan->administrative_regions_count ?? 0,
                        $kecamatan->transceivers_count ?? 0,
                        $status,
                        $kecamatan->created_at->format('d M Y')
                    ]);
                }
                
                fclose($file);
            };
            
            Log::info('Kecamatan Excel export by MukarramLuthfiAlManfaluti', [
                'total_records' => $kecamatans->count(),
                'timestamp' => now()->toDateTimeString()
            ]);
            
            return response()->stream($callback, 200, $headers);
            
        } catch (\Exception $e) {
            Log::error('Kecamatan Excel export error: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat export Excel. Silakan coba lagi.');
        }
    }

    /**
     *  PDF EXPORT (PLACEHOLDER)
     */
    public function exportPdf(Request $request)
    {
        try {
            $query = Kecamatan::withCount(['administrativeRegions', 'transceivers']);
            
            // Apply filters if present
            $query = $this->applyFilters($query, $request);
            
            $kecamatans = $query->get();
            
            $data = [
                'kecamatans' => $kecamatans,
                'total_count' => $kecamatans->count(),
                'export_date' => now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s'),
                'exported_by' => 'MukarramLuthfiAlManfaluti',
            ];
            
            Log::info('Kecamatan PDF export by MukarramLuthfiAlManfaluti', [
                'total_records' => $kecamatans->count(),
                'timestamp' => now()->toDateTimeString()
            ]);
            
            // For now, return JSON - will implement actual PDF later
            return response()->json([
                'success' => true,
                'message' => 'PDF export functionality akan diimplementasikan!',
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Kecamatan PDF export error: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat export PDF. Silakan coba lagi.');
        }
    }

    /**
     *  PRIVATE METHOD: APPLY FILTERS TO QUERY
     */
    private function applyFilters($query, Request $request)
    {
        // Global search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }
        
        // Sort
        $sortColumn = $request->get('sort', 'name');
        switch ($sortColumn) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'created_at':
                $query->orderBy('created_at', 'desc');
                break;
            case 'regions_count':
                $query->orderBy('administrative_regions_count', 'desc');
                break;
            case 'bts_count':
                $query->orderBy('transceivers_count', 'desc');
                break;
        }
        
        return $query;
    }
}