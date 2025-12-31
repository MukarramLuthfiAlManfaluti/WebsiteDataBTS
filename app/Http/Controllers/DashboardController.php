<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transceiver;
use App\Models\Kecamatan;
use App\Models\AdministrativeRegion;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $totalBts        = Transceiver::count();
            $btsAktif        = Transceiver::where('status', 'Aktif')->count();
            $totalKecamatan  = Kecamatan::count();
            $totalDesa       = AdministrativeRegion::count();
            $btsTidakAktif   = Transceiver::where('status', '!=', 'Aktif')->count();

            // 🔽 daftar kecamatan untuk dropdown
            $kecamatans = Kecamatan::select('id','name')->orderBy('name')->get();

            return view('dashboard', compact(
                'totalBts','btsAktif','btsTidakAktif','totalKecamatan','totalDesa','kecamatans'
            ));
        } catch (\Exception $e) {
            return view('dashboard', [
                'totalBts' => 0, 'btsAktif' => 0, 'btsTidakAktif' => 0,
                'totalKecamatan' => 0, 'totalDesa' => 0,
                'kecamatans' => collect(),
            ]);
        }
    }

    public function getMapData(Request $request)
    {
        try {
            $kecamatanId = $request->query('kecamatan_id');

            $q = Transceiver::with(['administrativeRegion.kecamatan'])
                ->select('id','site_id','site_name','no','pemilik_menara','status','latitude','longitude','alamat','administrative_region_id')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude');

            if (!empty($kecamatanId)) {
                $q->whereHas('administrativeRegion.kecamatan', function ($qq) use ($kecamatanId) {
                    $qq->where('id', $kecamatanId);
                });
            }

            $data = $q->get()->map(function ($t) {
                $lat = is_string($t->latitude)  ? str_replace(',', '.', $t->latitude)  : $t->latitude;
                $lng = is_string($t->longitude) ? str_replace(',', '.', $t->longitude) : $t->longitude;

                return [
                    'id'             => $t->id,
                    'display_name'   => $t->display_name, // accessor
                    'site_id'        => $t->site_id,
                    'no'             => $t->no,
                    'pemilik_menara' => $t->pemilik_menara,
                    'status'         => $t->status,
                    'latitude'       => (float) $lat,
                    'longitude'      => (float) $lng,
                    'alamat'         => $t->alamat,
                    // info kecamatan (buat tooltip/cek)
                    'kecamatan_id'   => optional($t->administrativeRegion->kecamatan)->id,
                    'kecamatan_name' => optional($t->administrativeRegion->kecamatan)->name,
                ];
            })->values();

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function getStatistics()
    {
        try {
            return response()->json([
                'total_bts' => Transceiver::count(),
                'bts_aktif' => Transceiver::where('status', 'Aktif')->count(),
                'total_kecamatan' => Kecamatan::count(),
                'total_desa' => AdministrativeRegion::count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'total_bts' => 0,
                'bts_aktif' => 0,
                'total_kecamatan' => 0,
                'total_desa' => 0
            ]);
        }
    }
}
