@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Buat Laporan Harian</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('laporan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Laporan</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul laporan" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Laporan</label>
                    <textarea name="isi_laporan" class="form-control" rows="5" placeholder="Tulis laporan kegiatan hari ini"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Masukkan lokasi kegiatan">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Laporan</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
