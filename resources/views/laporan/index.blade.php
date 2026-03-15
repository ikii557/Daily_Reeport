<form action="/laporan" method="POST" enctype="multipart/form-data">
@csrf

Tanggal
<input type="date" name="tanggal">

Jam
<input type="time" name="jam">

Lokasi
<input type="text" name="lokasi">

Nama Tempat
<input type="text" name="nama_tempat[]">

Kendala
<textarea name="kendala[]"></textarea>

Kondisi
<textarea name="kondisi[]"></textarea>

Foto
<input type="file" name="foto[]">

<button type="submit">Simpan</button>

</form>

