@extends('laporan.layout')

@section('judul', 'Laporan Data Periode')

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th class="tengah" style="width: 8%">No</th>
                <th style="width: 52%">Periode</th>
                <th style="width: 20%">Singkatan</th>
                <th style="width: 20%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($semua_periode as $periode)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $periode->periode }}</td>
                    <td>{{ $periode->singkatan }}</td>
                    <td>{{ $periode->status ? 'Aktif' : 'Tidak aktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="ringkas">Jumlah: {{ $semua_periode->count() }} periode</p>
@endsection
