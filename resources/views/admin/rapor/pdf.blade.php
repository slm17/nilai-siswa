<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rapor {{ $siswa->nama }}</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
        }

        body {
            font-size: 12px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .sub {
            text-align: center;
            color: #555;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #888;
            padding: 6px;
        }

        th {
            background: #efefef;
        }

        .center {
            text-align: center;
        }

        .mt-8 {
            margin-top: 24px;
        }

        .grid {
            display: flex;
            gap: 12px;
        }

        .card {
            border: 1px solid #888;
            padding: 8px;
            border-radius: 6px;
            flex: 1;
        }
    </style>
</head>

<body>
    <div class="title">
        <img src="{{ public_path('images/joly-roger.png') }}" alt="Logo" style="height:64px; object-fit:contain;">
    </div>
    <div class="title">{{ config('app.school_name') }}</div>
    <div class="sub">{{ config('app.school_address') }}</div>
    <div class="title" style="margin-top:6px;">LAPORAN HASIL BELAJAR</div>
    <div class="sub">{{ $tahun->label }}</div>

    <table style="margin-bottom:12px;">
        <tr>
            <td>Nama</td>
            <td><b>{{ $siswa->nama }}</b></td>
            <td>Kelas</td>
            <td><b>{{ $siswa->kelas->nama }}</b></td>
        </tr>
        <tr>
            <td>NIS</td>
            <td><b>{{ $siswa->nis }}</b></td>
            <td>Tahun Ajaran</td>
            <td><b>{{ $tahun->label }}</b></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th class="center">Tugas</th>
                <th class="center">UTS</th>
                <th class="center">UAS</th>
                <th class="center">Akhir</th>
                <th class="center">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @php $pred = fn($n)=>$n>=90?'A':($n>=80?'B':($n>=70?'C':'D')); @endphp
            @forelse($nilai as $i=>$n)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $n->pengajar->mapel->nama }}</td>
                    <td>{{ $n->pengajar->guru->nama }}</td>
                    <td class="center">{{ $n->tugas }}</td>
                    <td class="center">{{ $n->uts }}</td>
                    <td class="center">{{ $n->uas }}</td>
                    <td class="center"><b>{{ $n->akhir }}</b></td>
                    <td class="center"><b>{{ $pred($n->akhir) }}</b></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Belum ada nilai</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="grid mt-8">
        <div class="card">
            <div>Rata-Rata</div>
            <div style="font-size:18px;"><b>{{ $avgAkhir }}</b></div>
        </div>
        <div class="card">
            <div>Predikat</div>
            <div style="font-size:18px;">
                <b>{{ $avgAkhir >= 90 ? 'A' : ($avgAkhir >= 80 ? 'B' : ($avgAkhir >= 70 ? 'C' : 'D')) }}</b>
            </div>
        </div>
        <div class="card">
            <div>Peringkat Kelas</div>
            <div style="font-size:18px;"><b>{{ $rank ? $rank . ' / ' . $jumlahSiswaKelas : '-' }}</b></div>
        </div>
    </div>

    <div class="grid mt-8">
        <div style="flex:1; text-align:center;">
            <div>Wali Kelas</div><br><br><br>
            <div>_______________________</div>
        </div>
        <div style="flex:1; text-align:center;">
            <div>Orang Tua/Wali</div><br><br><br>
            <div>_______________________</div>
        </div>
    </div>
</body>

</html>
