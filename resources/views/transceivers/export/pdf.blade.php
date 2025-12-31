<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data BTS HSU</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .info-section {
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .status-aktif {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-tidak-aktif {
            background-color: #f8d7da;
            color: #721c24;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-perbaikan {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .coordinate-warning {
            background-color: #fff3cd;
            color: #856404;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN DATA BTS</h1>
        <h2>Kabupaten Hulu Sungai Utara</h2>
        <p>Dinas Komunikasi dan Informatika</p>
    </div>

    <!-- Export Info -->
    <div class="info-section">
        <div class="info-row">
            <strong>📊 Total Data:</strong>
            <span>{{ $total_count }} BTS</span>
        </div>
        <div class="info-row">
            <strong>📅 Tanggal Export:</strong>
            <span>{{ $export_date }}</span>
        </div>
        <div class="info-row">
            <strong>👤 Exported by:</strong>
            <span>{{ $user }}</span>
        </div>
        @if(!empty($filters))
            <div class="info-row">
                <strong>🔍 Filter Diterapkan:</strong>
                <span>
                    @if(!empty($filters['status']))
                        Status: {{ $filters['status'] }}
                    @endif
                    @if(!empty($filters['search']))
                        | Pencarian: "{{ $filters['search'] }}"
                    @endif
                    @if(!empty($filters['kecamatan_id']))
                        | Kecamatan ID: {{ $filters['kecamatan_id'] }}
                    @endif
                </span>
            </div>
        @endif
    </div>

    <!-- Data Table -->
    <table>
        <thead>
            <tr>
                <th width="3%">ID</th>
                <th width="8%">No BTS</th>
                <th width="6%">Site ID</th>
                <th width="15%">Nama Site</th>
                <th width="12%">Pemilik Menara</th>
                <th width="20%">Alamat</th>
                <th width="8%">Kecamatan</th>
                <th width="10%">Desa/Kel</th>
                <th width="6%">Latitude</th>
                <th width="6%">Longitude</th>
                <th width="6%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transceivers as $transceiver)
                <tr>
                    <td class="text-center">{{ $transceiver->id }}</td>
                    <td class="text-center">{{ $transceiver->no }}</td>
                    <td class="text-center">{{ $transceiver->site_id ?: 'N/A' }}</td>
                    <td>{{ $transceiver->site_name }}</td>
                    <td>{{ $transceiver->pemilik_menara }}</td>
                    <td>{{ Str::limit($transceiver->alamat, 50) }}</td>
                    <td>{{ $transceiver->administrativeRegion->kecamatan->name ?? 'N/A' }}</td>
                    <td>{{ $transceiver->administrativeRegion->name ?? 'N/A' }}</td>
                    <td class="text-center {{ ($transceiver->latitude && ($transceiver->latitude < -90 || $transceiver->latitude > 90)) ? 'coordinate-warning' : '' }}">
                        {{ $transceiver->latitude ?: 'N/A' }}
                    </td>
                    <td class="text-center {{ ($transceiver->longitude && ($transceiver->longitude < -180 || $transceiver->longitude > 180)) ? 'coordinate-warning' : '' }}">
                        {{ $transceiver->longitude ?: 'N/A' }}
                    </td>
                    <td class="text-center">
                        @if($transceiver->status == 'Aktif')
                            <span class="status-aktif">{{ $transceiver->status }}</span>
                        @elseif($transceiver->status == 'Tidak Aktif')
                            <span class="status-tidak-aktif">{{ $transceiver->status }}</span>
                        @else
                            <span class="status-perbaikan">{{ $transceiver->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Tidak ada data BTS yang ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>
            <strong>📋 Laporan Data BTS Kabupaten Hulu Sungai Utara</strong><br>
            Dokumen ini digenerate secara otomatis pada {{ $export_date }}<br>
            👤 Generated by: {{ $user }} | 🌐 Website BTS HSU
        </p>
        <p style="font-size: 8px; color: #999;">
            ⚠️ Koordinat dengan background kuning menunjukkan nilai diluar rentang normal<br>
            📊 Total {{ $total_count }} record BTS | 📄 PDF Export System v1.0
        </p>
    </div>
</body>
</html>