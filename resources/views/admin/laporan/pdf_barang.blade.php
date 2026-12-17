<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti Pengeluaran Barang</title>
    <!-- Font Awesome agar ikon logo dari SB Admin 2 tetap muncul saat cetak/preview -->
    <link href="/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5pt;
            color: #1f2937;
            margin: 0;
            padding: 32px 44px;
            background-color: #ffffff;
            line-height: 1.45;
        }

        .page-container {
            max-width: 794px; /* Proporsi kertas A4 */
            margin: 0 auto;
        }

        /* Header Atas */
        .top-header {
            display: table;
            width: 100%;
            margin-bottom: 24px;
        }

        .top-header-left {
            display: table-cell;
            vertical-align: middle;
            width: 45%;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14pt;
            font-weight: 800;
            color: #16a34a;
            line-height: 1.1;
        }

        .brand-logo i {
            font-size: 22pt;
            transform: rotate(-15deg);
        }

        .top-header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 55%;
            font-size: 10pt;
            font-weight: 600;
            color: #111827;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            margin-bottom: 24px;
        }

        .doc-title h1 {
            font-size: 12pt;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0 0 4px 0;
            color: #111827;
            text-transform: uppercase;
        }

        .doc-title .doc-number {
            font-size: 10pt;
            color: #374151;
            margin: 0;
        }

        /* Informasi Utama */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10pt;
        }

        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .info-label {
            width: 110px;
            font-weight: 600;
            color: #111827;
        }

        .info-sep {
            width: 14px;
            text-align: center;
        }

        .section-heading {
            font-weight: 700;
            color: #111827;
            margin-top: 8px;
            margin-bottom: 4px;
            font-size: 10pt;
        }

        .lead-text {
            font-size: 10pt;
            color: #374151;
            margin: 10px 0 10px 0;
        }

        /* Tabel Rincian Barang */
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        table.items-table th {
            background-color: #f3f4f6;
            color: #111827;
            font-weight: 700;
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            text-align: center;
        }

        table.items-table td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            color: #1f2937;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            margin-top: 10px;
            margin-bottom: 24px;
            font-size: 10pt;
            font-weight: 700;
            color: #111827;
        }

        /* Blok Tanda Tangan */
        .approval-block {
            margin-top: 18px;
            margin-bottom: 22px;
            page-break-inside: avoid;
        }

        .approval-title {
            font-weight: 700;
            font-size: 10pt;
            color: #111827;
            margin-bottom: 8px;
        }

        .approval-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        .approval-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .approval-label {
            width: 135px;
            color: #111827;
        }

        .approval-sep {
            width: 14px;
            text-align: center;
        }

        .sign-space {
            height: 36px;
        }

        /* Footer Bawah */
        .doc-footer {
            margin-top: 44px;
            padding-top: 12px;
            display: table;
            width: 100%;
            font-size: 8.5pt;
            color: #374151;
            line-height: 1.4;
        }

        .footer-left {
            display: table-cell;
            vertical-align: bottom;
            width: 65%;
        }

        .footer-right {
            display: table-cell;
            vertical-align: bottom;
            text-align: right;
            width: 35%;
            color: #16a34a;
            font-weight: 600;
        }

        @media print {
            body {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">

        <!-- Header Atas -->
        <div class="top-header">
            <div class="top-header-left">
                <div class="brand-logo">
                    <i class="fas fa-laugh-wink"></i>
                    <span>[Brand / Aplikasi]</span>
                </div>
            </div>
            <div class="top-header-right">
                [Nama Instansi / Perusahaan]
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="doc-title">
            <h1>BUKTI PENGELUARAN BARANG</h1>
            <p class="doc-number">Nomor: {{ $nomor_bukti ?? '[Nomor Bukti]' }}</p>
        </div>

        <!-- Tanggal -->
        <table class="info-table">
            <tr>
                <td class="info-label">Tanggal</td>
                <td class="info-sep">:</td>
                <td>{{ $tanggal ?? now()->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <!-- Kepada -->
        <div class="section-heading">Kepada :</div>
        <table class="info-table">
            <tr>
                <td class="info-label">Nama</td>
                <td class="info-sep">:</td>
                <td>{{ $penerima_nama ?? '[Nama Penerima Barang]' }}</td>
            </tr>
            <tr>
                <td class="info-label">Alamat</td>
                <td class="info-sep">:</td>
                <td>{{ $penerima_alamat ?? '[Alamat Penerima Barang]' }}</td>
            </tr>
        </table>

        <!-- Perihal -->
        <table class="info-table">
            <tr>
                <td class="info-label">Perihal</td>
                <td class="info-sep">:</td>
                <td>{{ $perihal ?? 'Pengeluaran Barang' }}</td>
            </tr>
        </table>

        <p class="lead-text">Berikut ini adalah rincian barang yang dikeluarkan dari gudang/toko kami:</p>

        <!-- Tabel Rincian Barang -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 7%;">No.</th>
                    <th style="width: 17%;">Kode Barang</th>
                    <th style="width: 28%;">Nama Barang</th>
                    <th style="width: 12%;">Satuan</th>
                    <th style="width: 12%;">Jumlah</th>
                    <th style="width: 24%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $key => $item)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td class="text-center">{{ $item->kode }}</td>
                        <td class="text-left">{{ $item->nama }}</td>
                        <td class="text-center">{{ $item->satuan ?? '-' }}</td>
                        <td class="text-center">{{ $item->jumlah ?? $item->stok }}</td>
                        <td class="text-left">{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data barang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Total Jumlah Barang -->
        <div class="total-row">
            Total Jumlah Barang: {{ $total_jumlah ?? (isset($data) ? $data->sum(fn($row) => $row->jumlah ?? $row->stok ?? 0) : '[Total Jumlah Barang]') }}
        </div>

        <!-- Diterima Oleh -->
        <div class="approval-block">
            <div class="approval-title">Diterima oleh :</div>
            <table class="approval-table">
                <tr>
                    <td class="approval-label">Nama</td>
                    <td class="approval-sep">:</td>
                    <td>{{ $penerima_nama ?? '[Nama Penerima Barang]' }}</td>
                </tr>
                <tr>
                    <td class="approval-label">Tanda Tangan</td>
                    <td class="approval-sep">:</td>
                    <td class="sign-space">{{ $ttd_penerima ?? '' }}</td>
                </tr>
            </table>
        </div>

        <!-- Diserahkan Oleh -->
        <div class="approval-block">
            <div class="approval-title">Diserahkan oleh :</div>
            <table class="approval-table">
                <tr>
                    <td class="approval-label">Nama</td>
                    <td class="approval-sep">:</td>
                    <td>{{ $petugas_nama ?? '[Nama Petugas Gudang/Toko]' }}</td>
                </tr>
                <tr>
                    <td class="approval-label">Tanda Tangan</td>
                    <td class="approval-sep">:</td>
                    <td class="sign-space">{{ $ttd_petugas ?? '' }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer Bawah -->
        <div class="doc-footer">
            <div class="footer-left">
                <strong>[Head Office / Kantor]</strong><br>
                [Alamat Baris 1]<br>
                [Alamat Baris 2]<br>
                [Kota &amp; Kode Pos]<br>
                <strong>P.</strong> [Nomor Telepon]
            </div>
            <div class="footer-right">
                [website-kamu.com]
            </div>
        </div>

    </div>
</body>
</html>