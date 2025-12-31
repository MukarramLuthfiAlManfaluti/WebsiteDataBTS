<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeRegion;
use App\Models\Kecamatan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\Transceiver;

class AdministrativeRegionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    try {
        $query = AdministrativeRegion::with(['kecamatan']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Filter by kecamatan
        if ($request->filled('kecamatan_id')) {
            $query->where('kecamatan_id', $request->kecamatan_id);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Order by name
        $query->orderBy('name', 'asc');

        // 🔥 PERBAIKAN: Ambil jumlah item per halaman dari request
        $perPage = $request->get('per_page', 10); // Default 10 jika tidak ada
        
        // 🔥 PERBAIKAN: Validasi nilai per_page
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        
        // 🔥 PERBAIKAN: Gunakan nilai per_page dari request
        $administrativeRegions = $query->withCount('transceivers')->paginate($perPage);

        // Get all kecamatans for filter dropdown
        $kecamatans = Kecamatan::orderBy('name', 'asc')->get();

        return view('administrative-regions.index', compact('administrativeRegions', 'kecamatans'));

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
         }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $kecamatans = Kecamatan::orderBy('name', 'asc')->get();

            if ($kecamatans->isEmpty()) {
                return redirect()->route('administrative-regions.index')
                    ->with('error', 'Tidak ada data kecamatan. Silakan tambah kecamatan terlebih dahulu.');
            }

            return view('administrative-regions.create', compact('kecamatans'));

        } catch (\Exception $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Terjadi kesalahan saat membuka form: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:administrative_regions,name,NULL,id,kecamatan_id,' . $request->kecamatan_id,
                'type' => 'required|in:Desa,Kelurahan',
                'kecamatan_id' => 'required|exists:kecamatans,id',
            ], [
                'name.required' => 'Nama desa/kelurahan wajib diisi.',
                'name.unique' => 'Nama desa/kelurahan sudah ada di kecamatan ini.',
                'type.required' => 'Tipe desa/kelurahan wajib dipilih.',
                'type.in' => 'Tipe harus Desa atau Kelurahan.',
                'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
                'kecamatan_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            ]);

            // Create new administrative region
            $administrativeRegion = AdministrativeRegion::create($validated);

            // SKIP ActivityLog for now - will add after migration
            // ActivityLog::createLogWithUser(
            //     'create',
            //     "Membuat {$administrativeRegion->type} baru: {$administrativeRegion->name}",
            //     $administrativeRegion,
            //     'MukarramLuthfiAlManfaluti'
            // );

            return redirect()
                ->route('administrative-regions.index')
                ->with('success', "✅ {$administrativeRegion->type} {$administrativeRegion->name} berhasil ditambahkan!");

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AdministrativeRegion $administrativeRegion)
    {
        try {
            // Load relationships - SKIP activityLogs for now
            $administrativeRegion->load([
                'kecamatan',
                'transceivers' => function ($query) {
                    $query->orderBy('site_name', 'asc');
                }
                // Skip activityLogs until migration is done
                // 'activityLogs' => function ($query) {
                //     $query->orderBy('created_at', 'desc')->limit(10);
                // }
            ]);

            // Calculate statistics for this region
            $stats = [
                'total_transceivers' => $administrativeRegion->transceivers->count(),
                'active_transceivers' => $administrativeRegion->transceivers->where('status', 'Aktif')->count(),
                'inactive_transceivers' => $administrativeRegion->transceivers->where('status', 'Tidak Aktif')->count(),
                'maintenance_transceivers' => $administrativeRegion->transceivers->where('status', 'Dalam Perbaikan')->count(),
            ];

            return view('administrative-regions.show', compact('administrativeRegion', 'stats'));

        } catch (ModelNotFoundException $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Data desa/kelurahan tidak ditemukan.');

        } catch (\Exception $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Terjadi kesalahan saat memuat detail: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdministrativeRegion $administrativeRegion)
    {
        try {
            // Load kecamatan relationship
            $administrativeRegion->load('kecamatan');

            // Get all kecamatans for dropdown
            $kecamatans = Kecamatan::orderBy('name', 'asc')->get();

            if ($kecamatans->isEmpty()) {
                return redirect()->route('administrative-regions.show', $administrativeRegion)
                    ->with('error', 'Tidak ada data kecamatan untuk dipilih.');
            }

            return view('administrative-regions.edit', compact('administrativeRegion', 'kecamatans'));

        } catch (ModelNotFoundException $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Data desa/kelurahan tidak ditemukan.');

        } catch (\Exception $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Terjadi kesalahan saat membuka form edit: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdministrativeRegion $administrativeRegion)
    {
        try {
            // Store old data for logging
            $oldData = $administrativeRegion->toArray();

            // Validation - allow same name if not changing
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:administrative_regions,name,' . $administrativeRegion->id . ',id,kecamatan_id,' . $request->kecamatan_id,
                'type' => 'required|in:Desa,Kelurahan',
                'kecamatan_id' => 'required|exists:kecamatans,id',
            ], [
                'name.required' => 'Nama desa/kelurahan wajib diisi.',
                'name.unique' => 'Nama desa/kelurahan sudah ada di kecamatan ini.',
                'type.required' => 'Tipe desa/kelurahan wajib dipilih.',
                'type.in' => 'Tipe harus Desa atau Kelurahan.',
                'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
                'kecamatan_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            ]);

            // Update the administrative region
            $administrativeRegion->update($validated);

            return redirect()
                ->route('administrative-regions.show', $administrativeRegion)
                ->with('success', "✅ {$administrativeRegion->type} {$administrativeRegion->name} berhasil diperbarui!");

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (ModelNotFoundException $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Data desa/kelurahan tidak ditemukan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengupdate data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdministrativeRegion $administrativeRegion)
    {
        try {
            // Check if has related transceivers
            $transceiverCount = $administrativeRegion->transceivers()->count();
            
            if ($transceiverCount > 0) {
                return redirect()->back()
                    ->with('error', "❌ Tidak dapat menghapus {$administrativeRegion->type} {$administrativeRegion->name} karena masih memiliki {$transceiverCount} BTS. Hapus BTS terlebih dahulu.");
            }

            // Store data for logging before deletion
            $name = $administrativeRegion->name;
            $type = $administrativeRegion->type;
            $kecamatanName = $administrativeRegion->kecamatan->name;

            // Delete the administrative region
            $administrativeRegion->delete();

            return redirect()
                ->route('administrative-regions.index')
                ->with('success', "✅ {$type} {$name} berhasil dihapus!");

        } catch (ModelNotFoundException $e) {
            return redirect()->route('administrative-regions.index')
                ->with('error', 'Data desa/kelurahan tidak ditemukan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }
}