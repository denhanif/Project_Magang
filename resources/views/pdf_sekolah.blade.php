<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Data Sekolah</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
        .header h2, .header h3 { margin: 0; color: #1e3a8a; }
        .header p { margin: 5px 0 0 0; color: #555; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f1f5f9; color: #1e3a8a; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .text-center { text-align: center; }
        .badge-negeri { color: #047857; font-weight: bold; }
        .badge-swasta { color: #b45309; font-weight: bold; }
        .summary-box { background-color: #eff6ff; padding: 10px; border: 1px solid #bfdbfe; font-weight: bold; margin-bottom: 15px; }
        .small-text { font-size: 9px; color: #666; }
    </style>
</head>
<body>

    <div class="header">
        <h2>REKAPITULASI PROFIL SMK</h2>
        <h3>CABANG DINAS PENDIDIKAN WILAYAH VII PROVINSI JAWA TENGAH</h3>
        <p>Dicetak pada: {{ date('d F Y - H:i') }} WIB</p>
    </div>

    <div class="summary-box">
        Total Sekolah Terdaftar: {{ $total_sekolah }} Instansi | Total Siswa: {{ number_format($total_siswa, 0, ',', '.') }} Siswa | Total Guru Pendidik: {{ number_format($total_guru, 0, ',', '.') }} Orang
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="22%">Nama Sekolah</th>
                <th width="12%">NPSN / NSS</th>
                <th width="11%">Status & Akred</th>
                <th width="20%">Kepala Sekolah & NIP</th>
                <th width="12%" class="text-center">Siswa (L/P/Tot)</th>
                <th width="10%" class="text-center">Guru & Tendik</th>
                <th width="10%">Kontak (WA)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schools as $index => $sch)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $sch->nama_sekolah }}</strong></td>
                <td>{{ $sch->npsn }}<br><span class="small-text">NSS: {{ $sch->nss ?? '-' }}</span></td>
                <td>
                    <span class="{{ $sch->status_sekolah == 'Negeri' ? 'badge-negeri' : 'badge-swasta' }}">{{ $sch->status_sekolah }}</span><br>
                    Akred: <strong>{{ $sch->akreditasi ?? '-' }}</strong>
                </td>
                <td>{{ $sch->nama_kepsek ?? '-' }}<br><span class="small-text">NIP: {{ $sch->nip_kepsek ?? '-' }}</span></td>
                <td class="text-center">
                    {{ number_format($sch->siswa_laki,0,',','.') }} / {{ number_format($sch->siswa_perempuan,0,',','.') }}<br>
                    <strong>{{ number_format($sch->total_siswa,0,',','.') }}</strong>
                </td>
                <td class="text-center">G: {{ $sch->jumlah_guru }}<br>T: {{ $sch->jumlah_tendik }}</td>
                <td>{{ $sch->kontak_operator ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>