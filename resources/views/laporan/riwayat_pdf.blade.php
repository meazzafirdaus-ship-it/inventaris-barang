<h2>Laporan Riwayat Perubahan Barang</h2>

<table border="1" width="100%">
    <tr>
        <th>Tanggal</th>
        <th>Nama Barang</th>
        <th>Aksi</th>
    </tr>

    @foreach($riwayat as $r)
    <tr>
        <td>{{ $r->created_at->format('d M Y H:i') }}</td>
        <td>{{ $r->item ? $r->item->nama_barang : 'Barang tidak ditemukan' }}</td>
        <td>{{ ucfirst($r->tipe_perubahan) }}: {{ $r->nilai_lama }} → {{ $r->nilai_baru }} {{ $r->keterangan ? '(' . $r->keterangan . ')' : '' }}</td>
    </tr>
    @endforeach
</table>