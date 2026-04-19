<h2>Laporan Data Barang</h2>
<p>Tanggal: {{ now()->format('d/m/Y H:i') }}</p>

@php
    $barangByKategori = collect($barang)->groupBy('kategori');
    $categoryNames = [
        'Elektronik' => 'Elektronik',
        'Furniture' => 'Furniture',
        'Lainnya' => 'Lainnya',
    ];
@endphp

@foreach($barangByKategori as $kategori => $items)
<h3 style="margin-top: 20px; margin-bottom: 10px;">{{ $categoryNames[$kategori] ?? $kategori }} ({{ count($items) }} barang)</h3>

<table border="1" width="100%" cellspacing="0" cellpadding="4" style="margin-bottom: 20px;">
    <thead>
        <tr style="background-color: #f0f0f0;">
            <th style="padding: 8px;">Nama Barang</th>
            <th style="padding: 8px;">Kondisi</th>
            <th style="padding: 8px; text-align: center;">Stok</th>
            <th style="padding: 8px; text-align: center;">Stok Minimal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $b)
        <tr>
            <td style="padding: 8px;">{{ $b->nama_barang }}</td>
            <td style="padding: 8px;">{{ ucfirst($b->kondisi) }}</td>
            <td style="padding: 8px; text-align: center;">
                @if($b->stok <= $b->stok_minimal)
                    <strong style="color: red;">{{ $b->stok }} ⚠</strong>
                @else
                    {{ $b->stok }}
                @endif
            </td>
            <td style="padding: 8px; text-align: center;">{{ $b->stok_minimal }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endforeach