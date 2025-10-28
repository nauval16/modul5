<!DOCTYPE html>
<html>
<head>
    <title>Form Input Mahasiswa</title>
</head>
<body>
    <h2>Input Data Mahasiswa</h2>

    <form action="/simpan-tamu" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>

        <label>Nomor Kamar:</label><br>
        <input type="number" name="nomor_kamar"><br><br>

        <label for="">Tanggal Cek-in</label>
        <input type="date" name="tanggal_cekin" id=""><br><br>

        <label for="">Tanggal Cek-out</label>
        <input type="date" name="tanggal_cekout" id=""><br><br>

        <label for="">Status Pembayaran</label>
        <select name="status_pembayaran" id="">
            <option value="Belum Bayar">Belum Bayar</option>
            <option value="Sudah Bayar">Sudah Bayar</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
