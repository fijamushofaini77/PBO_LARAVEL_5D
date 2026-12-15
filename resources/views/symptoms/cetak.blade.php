@extends('laporan.layout')

@section('judul', 'Laporan Data Gejala')

@section('isi')
    <table class="data">
        <thead>
            <tr>
                <th class="tengah" style="width: 8%">No</th>
                <th style="width: 40%">Nama gejala</th>
                <th style="width: 27%">Kategori</th>
                <th class="tengah" style="width: 25%">Total dicatat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($symptoms as $symptom)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $symptom->name }}</td>
                    <td>{{ ucfirst($symptom->category) }}</td>
                    <td class="tengah">{{ $symptom->symptom_logs_count }} kali</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="ringkas">Jumlah: {{ $symptoms->count() }} gejala</p>
@endsection
