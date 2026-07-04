<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan {{ $startDate->format('d-m-Y') }} - {{ $endDate->format('d-m-Y') }}</title>
    <style>
        @page {
            size: A4;
            margin: 16mm 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.45;
            background: #f3f4f6;
        }

        .page {
            max-width: 920px;
            margin: 24px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e5e7eb;
        }

        .title {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .subtitle {
            margin: 0;
            color: #6b7280;
        }

        .meta {
            text-align: right;
            color: #6b7280;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px;
            background: #f9fafb;
        }

        .card-label {
            margin: 0 0 8px;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 700;
        }

        .card-value {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .card-note {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 11px;
        }

        .section {
            margin-top: 24px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b7280;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #6b7280;
        }

        .empty {
            padding: 18px;
            border: 1px dashed #d1d5db;
            border-radius: 14px;
            color: #6b7280;
            text-align: center;
        }

        .split {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 18px;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .page {
                margin: 0;
                max-width: none;
                padding: 0;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div>
                <h1 class="title">Laporan Keuangan</h1>
                <p class="subtitle">
                    {{ $startDate->isSameDay($endDate) ? 'Laporan harian' : 'Laporan rentang tanggal' }}
                    · {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                </p>
            </div>
            <div class="meta">
                <div>KasirFnB</div>
                <div>Dibuat {{ now()->format('d M Y H:i') }}</div>
            </div>
        </div>

        <div class="summary">
            <div class="card">
                <p class="card-label">Pemasukan</p>
                <p class="card-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            </div>
            <div class="card">
                <p class="card-label">Pengeluaran</p>
                <p class="card-value">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            </div>
            <div class="card">
                <p class="card-label">Profit</p>
                <p class="card-value">{{ $profit >= 0 ? '' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}</p>
                <p class="card-note">Margin {{ number_format($profitMargin, 1) }}%</p>
            </div>
            <div class="card">
                <p class="card-label">Total Transaksi</p>
                <p class="card-value">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
            </div>
            <div class="card">
                <p class="card-label">Produk Terlaris</p>
                @if($topProduct)
                    <p class="card-value" style="font-size: 16px;">{{ $topProduct['name'] }}</p>
                    <p class="card-note">{{ $topProduct['qty'] }} terjual</p>
                @else
                    <p class="card-value" style="font-size: 16px;">-</p>
                    <p class="card-note">Belum ada data</p>
                @endif
            </div>
        </div>

        <div class="split">
            <div class="section">
                <h2 class="section-title">Detail Transaksi</h2>
                @if($transactions->isEmpty())
                    <div class="empty">Tidak ada transaksi pada periode ini.</div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pembayaran</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>
                                        <div>{{ $transaction->invoice_number }}</div>
                                        <div class="muted">{{ $transaction->customer_name ?: '-' }}</div>
                                    </td>
                                    <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                                    <td>{{ ucfirst($transaction->payment_method) }}</td>
                                    <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="section">
                <h2 class="section-title">Insight</h2>
                @if(empty($topProducts) && $expenseByCategory->isEmpty())
                    <div class="empty">Belum ada insight pada periode ini.</div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Ringkasan</th>
                                <th class="text-right">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_slice($topProducts, 0, 5, true) as $name => $data)
                                <tr>
                                    <td>{{ $name }} <span class="muted">({{ $data['qty'] }} terjual)</span></td>
                                    <td class="text-right">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            @foreach($expenseByCategory as $category => $amount)
                                <tr>
                                    <td>Expense: {{ $category }}</td>
                                    <td class="text-right">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Detail Pengeluaran</h2>
            @if($expenses->isEmpty())
                <div class="empty">Tidak ada pengeluaran pada periode ini.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th class="text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                            <tr>
                                <td>{{ $expense->description }}</td>
                                <td>{{ $expense->expense_date->format('d M Y') }}</td>
                                <td>{{ $expense->category }}</td>
                                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
