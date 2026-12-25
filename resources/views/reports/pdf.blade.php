<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan BM Garage</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 20px; color: #334155; }
        .header-container { text-align: center; margin-bottom: 25px; border-bottom: 3px double #0F172A; padding-bottom: 10px; }
        h1 { margin: 0; color: #1E1B4B; font-size: 26px; font-weight: 900; letter-spacing: 1px; text-transform: uppercase; }
        .subtitle { margin: 4px 0 0 0; color: #4F46E5; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .meta-info { width: 100%; margin-bottom: 20px; font-size: 13px; }
        .meta-info td { border: none; padding: 2px 0; }
        
        /* Styling Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        th, td { padding: 9px 12px; text-align: left; font-size: 13px; }
        th { background-color: #1E1B4B; color: white; font-weight: bold; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; }
        td { border-bottom: 1px solid #E2E8F0; color: #334155; }
        
        /* Grouping Headers & Footers */
        .month-header { background-color: #4F46E5; color: white; font-weight: bold; font-size: 13px; padding: 6px 12px; }
        .date-header { background-color: #F1F5F9; color: #1E1B4B; font-weight: bold; font-size: 12px; border-bottom: 2px solid #CBD5E1; }
        
        .subtotal-day { background-color: #FAFAFA; font-weight: bold; text-align: right; color: #0F766E; border-bottom: 1px solid #CBD5E1; font-size: 12px; }
        .subtotal-month { background-color: #EEF2FF; font-weight: bold; text-align: right; color: #4F46E5; border-bottom: 2px solid #4F46E5; font-size: 13px; }
        
        .grand-total-box { border: 2px solid #1E1B4B; background-color: #F8FAFC; padding: 12px; text-align: right; margin-top: 25px; border-radius: 8px; }
        .grand-total-title { text-transform: uppercase; font-size: 12px; color: #64748B; font-weight: bold; }
        .grand-total-amount { font-size: 20px; font-weight: 900; color: #1E1B4B; margin-top: 2px; }
        
        .footer { text-align: center; margin-top: 40px; color: #94A3B8; font-size: 11px; border-top: 1px dashed #E2E8F0; padding-top: 15px; }
    </style>
</head>
<body>

    <div class="header-container">
        <h1>BM GARAGE</h1>
        <div class="subtitle">Laporan Pendapatan Berkala Bengkel</div>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 15%;"><strong>Periode Analisis</strong></td>
            <td style="width: 2%;">:</td>
            <td>{{ ucfirst(str_replace('-', ' ', $period)) }}</td>
            <td style="text-align: right; color: #64748B;"><strong>Tanggal Cetak:</strong> {{ now()->format('d F Y H:i') }} WIB</td>
        </tr>
    </table>

    @php
        // Grouping transaksi berdasarkan Bulan, kemudian berdasarkan Tanggal di dalam bulan tersebut
        $groupedByMonth = $transactions->groupBy(function($item) {
            return \Carbon\Carbon::parse($item->tanggal)->format('F Y');
        });
    @endphp

    @foreach($groupedByMonth as $monthName => $monthTransactions)
        @php
            $groupedByDate = $monthTransactions->groupBy(function($item) {
                return \Carbon\Carbon::parse($item->tanggal)->format('d F Y');
            });
            $totalMonthRevenue = $monthTransactions->sum('total');
        @endphp

        <table>
            <thead>
                <tr>
                    <th colspan="5" class="month-header"> Blok Bulan: {{ $monthName }}</th>
                </tr>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th style="width: 22%;">No. Invoice</th>
                    <th style="width: 40%;">Nama Pelanggan</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 20%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($groupedByDate as $dateName => $dateTransactions)
                    @php $totalDayRevenue = $dateTransactions->sum('total'); @endphp
                    
                    <tr>
                        <td colspan="5" class="date-header">
                            <i class="far fa-calendar"></i> Tanggal: {{ $dateName }}
                        </td>
                    </tr>

                    @foreach($dateTransactions as $trx)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td style="font-family: monospace; font-size: 12px;">{{ $trx->invoice_number }}</td>
                        <td>{{ $trx->nama_pelanggan }}</td>
                        <td><span style="color: #10B981; font-weight: bold;">Selesai</span></td>
                        <td style="text-align: right;">Rp {{ number_format($trx->total) }}</td>
                    </tr>
                    @endforeach

                    <tr>
                        <td colspan="4" class="subtotal-day">Total Pendapatan ({{ $dateName }}):</td>
                        <td class="subtotal-day">Rp {{ number_format($totalDayRevenue) }}</td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="4" class="subtotal-month">TOTAL PENDAPATAN BULAN ({{ $monthName }}):</td>
                    <td class="subtotal-month">Rp {{ number_format($totalMonthRevenue) }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

    <div class="grand-total-box">
        <div class="grand-total-title">Grand Total Keseluruhan (Selesai)</div>
        <div class="grand-total-amount">Rp {{ number_format($totalRevenue) }}</div>
    </div>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh sistem manajemen BM Garage dan bersifat sah.<br>
        Gunakan data laporan ini untuk kebutuhan pembukuan internal berkala.
    </div>

</body>
</html>