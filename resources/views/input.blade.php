<h2>Input Data Mahasiswa</h2>

<form method="POST" action="/mahasiswa/store">
    @csrf

    NIM <br>
    <input type="text" name="nim"><br><br>

    Nama <br>
    <input type="text" name="nama"><br><br>

    Domisili <br>
    <input type="text" name="domisili"><br><br>

    <input type="submit" value="Simpan">
</form>