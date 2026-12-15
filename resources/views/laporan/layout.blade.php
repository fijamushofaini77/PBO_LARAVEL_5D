<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('judul')</title>
    <style>
        @page { margin: 32mm 15mm 22mm 15mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #1f1f1f; }
        header { position: fixed; top: -26mm; left: 0; right: 0; height: 22mm; border-bottom: 0.6mm solid #f43f5e; }
        header .nama { font-size: 15pt; font-weight: bold; color: #be123c; }
        header .ket { font-size: 9pt; color: #555555; }
        footer { position: fixed; bottom: -16mm; left: 0; right: 0; height: 10mm; font-size: 8pt; color: #666666; border-top: 0.2mm solid #cccccc; padding-top: 2mm; }
        footer .kanan { float: right; }
        .halaman:after { content: "Halaman " counter(page); }
        h1.judul { font-size: 13pt; text-align: center; margin: 0 0 6mm 0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background-color: #f43f5e; color: #ffffff; padding: 2mm; border: 0.2mm solid #f43f5e; text-align: left; }
        table.data td { padding: 2mm; border: 0.2mm solid #bbbbbb; }
        table.data tr { page-break-inside: avoid; }
        thead { display: table-header-group; }
        .tengah { text-align: center; }
        .ringkas { margin-top: 4mm; }
        .ttd { margin-top: 12mm; width: 60mm; margin-left: auto; text-align: center; page-break-inside: avoid; }
        .ttd .garis { margin-top: 18mm; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <div class="nama">RED MENSTRUASI</div>
        <div class="ket">Aplikasi pencatatan siklus menstruasi</div>
    </header>

    <footer>
        <span>Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</span>
        <span class="kanan halaman"></span>
    </footer>

    <main>
        <h1 class="judul">@yield('judul')</h1>
        @yield('isi')

        <div class="ttd">
            <div>{{ now()->translatedFormat('d F Y') }}</div>
            <div>Pembuat laporan,</div>
            <div class="garis">{{ auth()->user()->name }}</div>
        </div>
    </main>
</body>
</html>
