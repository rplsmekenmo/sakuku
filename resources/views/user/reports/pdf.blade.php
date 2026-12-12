<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan SakuKu - {{ $periodLabel }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1F1838;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #7C4DFF;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #6B3CE6;
            margin: 0 0 4px;
        }
        .subtitle {
            color: #6F648F;
            margin: 0;
            font-size: 11px;
        }
        .meta {
            margin-top: 8px;
            font-size: 10px;
            color: #555;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .summary-table td {
            width: 25%;
            padding: 10px 12px;
            border: 1px solid #E5DDF5;
            background: #F8F6FF;
            vertical-align: top;
        }
        .summary-label {
            font-size: 9px;
            color: #6F648F;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
        }
        .income { color: #059669; }
        .expense { color: #E11D48; }
        .transfer { color: #2563EB; }
        h3 {
            font-size: 13px;
            color: #241942;
            margin: 18px 0 8px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table th {
            background: #7C4DFF;
            color: #FFFFFF;
            padding: 8px;
            text-align: left;
            font-size: 10px;
        }
        table.data-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #EAE4F7;
            font-size: 10px;
        }
        table.data-table tr:nth-child(even) td {
            background: #FAF8FF;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 24px;
            font-size: 9px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">SakuKu — Laporan Keuangan</p>
        <p class="subtitle">Periode: {{ $periodLabel }}</p>
        <div class="meta">
            Nama: {{ $user->name }} | Public ID: #{{ $user->public_id ?? '-' }} | Dicetak: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Transfer</div>
                <div class="summary-value transfer">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Selisih Bersih</div>
                <div class="summary-value">Rp {{ number_format($balance, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    @if ($topExpenseCategories->count() > 0)
        <h3>Pengeluaran per Kategori</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="text-right">Nominal</th>
                    <th class="text-right">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topExpenseCategories as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td class="text-right">Rp {{ number_format($item['amount'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ $item['percentage'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h3>Daftar Transaksi ({{ $transactions->count() }})</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Wallet</th>
                <th>Jenis</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaction->transaction_date?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $transaction->title }}</td>
                    <td>{{ $transaction->category?->name ?? ($transaction->type === 'transfer' ? 'Transfer' : '-') }}</td>
                    <td>{{ $transaction->wallet?->name ?? '-' }}</td>
                    <td>{{ ucfirst($transaction->type) }}</td>
                    <td class="text-right">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh SakuKu Personal Finance Manager.
    </div>
</body>
</html>
