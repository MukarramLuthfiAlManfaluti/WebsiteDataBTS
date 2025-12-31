<?php

namespace App\Http\Controllers;

use App\Models\Transceiver;
use App\Models\Kecamatan;
use App\Models\AdministrativeRegion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class TransceiverController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Transceiver::with(['administrativeRegion.kecamatan']);
            $this->applyFilters($query, $request);
            
            // Sorting
            $sortColumn = $request->get('sort', 'created_at');
            $sortDirection = $request->get('direction', 'desc');
            $allowedSortColumns = ['site_name', 'site_id', 'status', 'pemilik_menara', 'created_at', 'updated_at'];
            
            $query->orderBy(in_array($sortColumn, $allowedSortColumns) ? $sortColumn : 'created_at', $sortDirection);

            // setelah filter, sebelum paginate()
$allowedSort = ['created_at','site_name','status','no_num']; // whitelist biar aman
$sort = in_array($request->get('sort'), $allowedSort, true) ? $request->get('sort') : 'created_at';
$direction = strtolower($request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

switch ($sort) {
    case 'no_num':
        // Urut berdasarkan angka di belakang "BTS-xxx"
        // Kompatibel luas (tanpa regex):
        $query->orderByRaw("CAST(SUBSTRING_INDEX(no, '-', -1) AS UNSIGNED) {$direction}");
        // (opsional) dorong baris tanpa 'no' ke bawah:
        // $query->orderByRaw("(no IS NULL OR no = '') ASC");
        break;

    case 'site_name':
        $query->orderBy('site_name', $direction);
        break;

    case 'status':
        $query->orderBy('status', $direction)->orderBy('site_name', 'asc'); // tie-breaker
        break;

    case 'created_at':
    default:
        $query->orderBy('created_at', $direction);
        break;
}

$transceivers = $query->paginate(15)->appends(request()->query());

            
            // Pagination
            $perPage = in_array($request->get('per_page', 15), [10, 15, 25, 50, 100]) ? $request->get('per_page', 15) : 15;
            $transceivers = $query->paginate($perPage);
            
            // Statistics
            $stats = $this->getStatistics();
            
            // Filter data
            $filterData = $this->getFilterData();
            
            return view('transceivers.index', array_merge($stats, $filterData, compact('transceivers')));
            
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
        }
    }

    public function show(Transceiver $transceiver)
    {
        $transceiver->load(['administrativeRegion.kecamatan']);
        return view('transceivers.show', compact('transceiver'));
    }

    public function create()
    {
        $kecamatans = Kecamatan::orderBy('name')->get();
        $administrativeRegions = AdministrativeRegion::with('kecamatan')->orderBy('name')->get();
        return view('transceivers.create', compact('kecamatans', 'administrativeRegions'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $this->validateTransceiverData($request);
            $this->prepareDataForStorage($validated);

            DB::beginTransaction();
            
            $transceiver = Transceiver::create($validated);
            $displayName = $this->getDisplayName($transceiver);
            
            DB::commit();
            
            $successMessage = "✅ BTS '{$displayName}' berhasil ditambahkan!";
            
            if ($request->has('save_and_add')) {
                return redirect()->route('transceivers.create')->with('success', $successMessage . ' Silakan tambah yang lain.');
            }
            
            return redirect()->route('transceivers.index')->with('success', "🎉 " . $successMessage);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan pada data yang diinput. Silakan periksa dan perbaiki.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function edit(Transceiver $transceiver)
    {
        try {
            $transceiver->load(['administrativeRegion.kecamatan']);
            
            $kecamatans = Kecamatan::orderBy('name')->get();
            $administrativeRegions = AdministrativeRegion::with('kecamatan')->orderBy('name')->get();
            
            $currentKecamatan = $transceiver->administrativeRegion->kecamatan ?? null;
            $currentKecamatanId = $currentKecamatan ? $currentKecamatan->id : null;
            $currentRegions = $currentKecamatanId 
                ? AdministrativeRegion::where('kecamatan_id', $currentKecamatanId)->orderBy('name')->get()
                : collect();
            
            return view('transceivers.edit', compact(
                'transceiver', 'kecamatans', 'administrativeRegions',
                'currentKecamatan', 'currentKecamatanId', 'currentRegions'
            ));
            
        } catch (\Exception $e) {
            return redirect()->route('transceivers.index')
                           ->with('error', 'Terjadi kesalahan saat memuat form edit. Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Transceiver $transceiver)
    {
        try {
            $validated = $this->validateTransceiverData($request, $transceiver);
            $this->validateRegionRelationship($validated);
            $this->prepareDataForStorage($validated);
            
            DB::beginTransaction();
            
            $transceiver->update($validated);
            $displayName = $this->getDisplayName($transceiver);
            
            DB::commit();
            
            return redirect()->route('transceivers.index')
                           ->with('success', "✅ BTS '{$displayName}' berhasil diperbarui!");
                           
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan pada data yang diinput. Silakan periksa dan perbaiki.');
                        
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function destroy(Transceiver $transceiver)
    {
        try {
            DB::beginTransaction();
            
            $displayName = $this->getDisplayName($transceiver);
            $transceiver->delete();
            
            DB::commit();
            
            return redirect()->route('transceivers.index')
                           ->with('success', "🗑️ BTS '{$displayName}' berhasil dihapus!");
                           
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }

    public function getAdministrativeRegions($kecamatanId)
    {
        try {
            $regions = AdministrativeRegion::where('kecamatan_id', $kecamatanId)
                                         ->select('id', 'name', 'type')
                                         ->orderBy('name')
                                         ->get();
            
            return response()->json([
                'success' => true,
                'regions' => $regions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading data'
            ], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $format = $request->get('format', 'excel');
            
            $query = Transceiver::with(['administrativeRegion.kecamatan']);
            $this->applyFilters($query, $request);
            
            $transceivers = $query->orderBy('created_at', 'desc')->get();
            $filters = $request->only(['search', 'status', 'kecamatan_id', 'pemilik_menara']);
            
            switch ($format) {
                case 'excel':
                    return $this->exportExcel($transceivers, $filters);
                case 'pdf':
                    return $this->exportPdf($transceivers, $filters);
                default:
                    return $this->exportExcel($transceivers, $filters);
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export gagal: ' . $e->getMessage());
        }
    }

    private function exportExcel($transceivers, $filters = [])
    {
        $data = [
            'transceivers' => $transceivers,
            'total_count' => $transceivers->count(),
            'export_date' => now()->setTimezone('Asia/Jakarta')->format('d F Y, H:i:s') . ' WIB',
            'user' => 'MukarramLuthfiAlManfaluti',
            'filters' => $filters
        ];
        
        // Generate filename with timestamp
        $filename = 'BTS_HSU_' . now()->format('Y-m-d_H-i-s') . '.xls';
        
        // Set headers for Excel download
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
            'Pragma' => 'public',
        ];
        
        // Return view with download headers
        return response()
            ->view('transceivers.export.excel', $data)
            ->withHeaders($headers);
    }

    private function exportPdf($transceivers, $filters = [])
    {
        $data = [
            'transceivers' => $transceivers,
            'total_count' => $transceivers->count(),
            'export_date' => now()->setTimezone('Asia/Jakarta')->format('d F Y, H:i:s') . ' WIB',
            'user' => 'MukarramLuthfiAlManfaluti',
            'filters' => $filters
        ];
        
        return view('transceivers.export.pdf', $data);
    }

    public function getDashboardStats()
    {
        try {
            $stats = [
                'total' => Transceiver::count(),
                'active' => Transceiver::where('status', 'Aktif')->count(),
                'inactive' => Transceiver::where('status', 'Tidak Aktif')->count(),
                'maintenance' => Transceiver::where('status', 'Dalam Perbaikan')->count(),
                'with_coordinates' => Transceiver::whereNotNull('latitude')->whereNotNull('longitude')->count(),
                'recent_additions' => Transceiver::where('created_at', '>=', now()->subDays(7))->count(),
            ];
            
            return response()->json(['success' => true, 'data' => $stats]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error loading statistics'], 500);
        }
    }

    public function bulkDelete(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:transceivers,id'
            ]);
            
            DB::beginTransaction();
            
            $deletedCount = Transceiver::whereIn('id', $request->ids)->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil menghapus {$deletedCount} data BTS",
                'deleted_count' => $deletedCount
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data'
            ], 500);
        }
    }

    public function bulkUpdateStatus(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:transceivers,id',
                'status' => 'required|in:Aktif,Tidak Aktif,Dalam Perbaikan'
            ]);
            
            DB::beginTransaction();
            
            $updatedCount = Transceiver::whereIn('id', $request->ids)
                                     ->update(['status' => $request->status]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil mengubah status {$updatedCount} data BTS menjadi {$request->status}",
                'updated_count' => $updatedCount
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengubah status'
            ], 500);
        }
    }

    public function checkSiteId(Request $request)
    {
        $siteId = $request->get('site_id');
        $id = $request->get('id'); // untuk edit
        
        $query = Transceiver::where('site_id', $siteId);
        if ($id) {
            $query->where('id', '!=', $id);
        }
        
        $exists = $query->exists();
        
        return response()->json(['exists' => $exists]);
    }

    // Helper methods
    private function getStatistics()
    {
        return [
            'totalTransceivers' => Transceiver::count(),
            'activeTransceivers' => Transceiver::where('status', 'Aktif')->count(),
            'inactiveTransceivers' => Transceiver::where('status', 'Tidak Aktif')->count(),
            'maintenanceTransceivers' => Transceiver::where('status', 'Dalam Perbaikan')->count(),
        ];
    }

    private function getFilterData()
    {
        return [
            'kecamatans' => Kecamatan::orderBy('name')->get(),
            'administrativeRegions' => AdministrativeRegion::with('kecamatan')->orderBy('name')->get(),
            'statuses' => ['Aktif', 'Tidak Aktif', 'Dalam Perbaikan'],
            'pemilikMenaras' => Transceiver::distinct()->pluck('pemilik_menara')->filter()->sort()->values(),
        ];
    }

    private function validateTransceiverData(Request $request, Transceiver $transceiver = null)
    {
        $rules = [
            'site_id' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-z0-9_-]+$/'
            ],
            'site_name' => 'nullable|string|min:3|max:255',
            'no' => 'nullable|string|max:100',
            'pemilik_menara' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'kecamatan_id' => 'required|exists:kecamatans,id',
            'administrative_region_id' => 'required|exists:administrative_regions,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:Aktif,Tidak Aktif,Dalam Perbaikan'
        ];

        if ($transceiver) {
            $rules['site_id'][] = Rule::unique('transceivers')->ignore($transceiver->id);
        } else {
            $rules['site_id'][] = 'unique:transceivers,site_id';
        }

        $messages = [
            'site_id.required' => 'Site ID wajib diisi.',
            'site_id.min' => 'Site ID minimal 3 karakter.',
            'site_id.unique' => 'Site ID sudah digunakan, silakan gunakan Site ID yang lain.',
            'site_id.regex' => 'Site ID hanya boleh berisi huruf, angka, underscore, dan dash.',
            'site_name.min' => 'Nama site minimal 3 karakter.',
            'pemilik_menara.required' => 'Pemilik menara wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'administrative_region_id.required' => 'Desa/Kelurahan wajib dipilih.',
            'status.required' => 'Status operasional wajib dipilih.',
            'status.in' => 'Status harus salah satu dari: Aktif, Tidak Aktif, Dalam Perbaikan.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada dalam rentang -90 sampai 90.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada dalam rentang -180 sampai 180.',
        ];

        return $request->validate($rules, $messages);
    }

    private function validateRegionRelationship($validated)
    {
        $selectedRegion = AdministrativeRegion::with('kecamatan')->find($validated['administrative_region_id']);
        
        if (!$selectedRegion) {
            throw new \Exception('Desa/Kelurahan tidak ditemukan.');
        }

        if ($selectedRegion->kecamatan_id != $validated['kecamatan_id']) {
            throw new \Exception('Desa/Kelurahan tidak sesuai dengan Kecamatan yang dipilih.');
        }
    }

    private function prepareDataForStorage(&$validated)
    {
        unset($validated['kecamatan_id']);
        
        // Jangan ubah site_id karena sekarang required
        foreach (['site_name', 'no', 'latitude', 'longitude'] as $field) {
            if (isset($validated[$field]) && trim($validated[$field]) === '') {
                $validated[$field] = null;
            }
        }
        
        // Pastikan site_id tidak kosong
        if (isset($validated['site_id'])) {
            $validated['site_id'] = trim($validated['site_id']);
        }
    }

    private function getDisplayName(Transceiver $transceiver)
    {
        return $transceiver->site_name ?: 
               ($transceiver->site_id ? "BTS {$transceiver->site_id}" : 
               "BTS #{$transceiver->id}");
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('site_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('site_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('alamat', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('pemilik_menara', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('no', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('pemilik_menara')) {
            $query->where('pemilik_menara', 'LIKE', "%{$request->pemilik_menara}%");
        }
        
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('administrativeRegion.kecamatan', function($q) use ($request) {
                $q->where('id', $request->kecamatan_id);
            });
        }
        
        if ($request->filled('administrative_region_id')) {
            $query->where('administrative_region_id', $request->administrative_region_id);
        }
        
        return $query;
    }
}