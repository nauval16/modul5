<!DOCTYPE html>
<html>
<head>
    <title>Daftar tamu</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama Tamu</th>
            <th>Nomor Kamar</th>
            <th>Tanggal Chek-in</th>
            <th>Tanggal Chek-out</th>
            <th>Status pembayaran</th>
        </tr>

        @foreach($tamu as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->nama }}</td>
            <td>{{ $t->nomor_kamar }}</td>
            <td>{{ $t->tanggal_cekin }}</td>
            <td>{{ $t->tanggal_cekout }}</td>
            <td>{{ $t->status_pembayaran }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
