<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .info-table { margin-bottom: 20px; }
        .data-table { border-collapse: collapse; width: 100%; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .data-table th { background-color: #2E75B6; color: white; font-weight: bold; text-align: center; }
        .status-aktif { background-color: #d4edda; color: #155724; }
        .status-tidak-aktif { background-color: #f8d7da; color: #721c24; }
        .status-perbaikan { background-color: #fff3cd; color: #856404; }
        .coordinate-warning { background-color: #fff3cd; color: #856404; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <h1>LAPORAN DATA BTS KABUPATEN HULU SUNGAI UTARA</h1>
        <h3>Dinas Komunikasi dan Informatika</h3>
    </div>

    <!-- Export Info Section -->
    <table class="info-table">
        <tr>
            <td><strong>Tanggal Export:</strong></td>
            <td>{{ $export_date }}</td>
            <td><strong>Total Data:</strong></td>
            <td>{{ $total_count }} BTS</td>
        </tr>
        <tr>
            <td><strong>Export oleh:</strong></td>
            <td>{{ $user }}</td>
            <td><strong>Status:</strong></td>
            <td>
                @if(!empty($filters))
                    @if(!empty($filters['status']))
                        Status: {{ $filters['status'] }}
                    @endif
                    @if(!empty($filters['search']))
                        | Pencarian: "{{ $filters['search'] }}"
                    @endif
                    @if(!empty($filters['kecamatan_id']))
                        | Kecamatan ID: {{ $filters['kecamatan_id'] }}
                    @endif
                @else
                    Semua Data
                @endif
            </td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>No BTS</th>
                <th>Site ID</th>
                <th>Nama Site</th>
                <th>Pemilik Menara</th>
                <th>Alamat</th>
                <th>Kecamatan</th>
                <th>Desa/Kelurahan</th>
                <th>Tipe</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Diupdate</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transceivers as $index => $transceiver)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">{{ $transceiver->no }}</td>
                    <td class="center">{{ $transceiver->site_id ?: '-' }}</td>
                    <td>{{ $transceiver->site_name }}</td>
                    <td>{{ $transceiver->pemilik_menara }}</td>
                    <td>{{ $transceiver->alamat }}</td>
                    <td>{{ $transceiver->administrativeRegion->kecamatan->name ?? '-' }}</td>
                    <td>{{ $transceiver->administrativeRegion->name ?? '-' }}</td>
                    <td class="center">{{ $transceiver->administrativeRegion->type ?? '-' }}</td>
                    <td class="center {{ ($transceiver->latitude && ($transceiver->latitude < -90 || $transceiver->latitude > 90)) ? 'coordinate-warning' : '' }}">
                        {{ $transceiver->latitude ?: '-' }}
                        @if($transceiver->latitude && ($transceiver->latitude < -90 || $transceiver->latitude > 90))
                            ⚠️
                        @endif
                    </td>
                    <td class="center {{ ($transceiver->longitude && ($transceiver->longitude < -180 || $transceiver->longitude > 180)) ? 'coordinate-warning' : '' }}">
                        {{ $transceiver->longitude ?: '-' }}
                        @if($transceiver->longitude && ($transceiver->longitude < -180 || $transceiver->longitude > 180))
                            ⚠️
                        @endif
                    </td>
                    <td class="center 
                        @if($transceiver->status == 'Aktif') status-aktif
                        @elseif($transceiver->status == 'Tidak Aktif') status-tidak-aktif
                        @else status-perbaikan
                        @endif">
                        @if($transceiver->status == 'Aktif')
                            🟢 {{ $transceiver->status }}
                        @elseif($transceiver->status == 'Tidak Aktif')
                            🔴 {{ $transceiver->status }}
                        @else
                            🟡 {{ $transceiver->status }}
                        @endif
                    </td>
                    <td class="center">{{ $transceiver->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                    <td class="center">{{ $transceiver->updated_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="center">Tidak ada data BTS yang ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
