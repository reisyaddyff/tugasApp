<h2>Data Mahasiswa</h2>

<a href="/mahasiswa/create">Tambah Data</a>

<table border="1">
<tr>
<th>NIM</th>
<th>Nama</th>
<th>Domisili</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $d->nim }}</td>
<td>{{ $d->nama }}</td>
<td>{{ $d->domisili }}</td>
</tr>
@endforeach

</table>