{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            background: #f5f7fb;
            color: #111827;
            font-size: 12px;
        }

        .page {
            padding: 38px;
        }

        .hero{
            background:#3461ff;
            padding:28px;
            border-radius:28px;
            color:white;
            position:relative;
            overflow:hidden;
            margin-bottom:20px;
        }

        .circle{
            position:absolute;
            width:180px;
            height:180px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            right:25px;
            bottom:-20px;
        }

        .top-table{
            width:100%;
        }

        .brand{
            font-size:24px;
            font-weight:bold;
        }

        .sub{
            font-size:11px;
            margin-top:6px;
            color:rgba(255,255,255,.7);
        }

        .title{
            font-size:28px;
            font-weight:bold;
            text-align:right;
        }

        .period{
            text-align:right;
            margin-top:8px;
            color: rgba(255,255,255,.7);
        }

        .info-card {
            background: white;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 18px;
            border: 1px solid #e5e7eb;
        }

        .info-card table {
            width: 100%;
        }

        .info-card td {
            padding: 8px 0;
        }

        .label {
            color: #6b7280;
            width: 130px;
        }

        .value {
            font-weight: bold;
            color: #111827;
        }

        .section {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 18px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .15em;
            color: #6b7280;
            margin-bottom: 14px;
        }

        .salary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .salary-table td {
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .salary-table tr:last-child td {
            border: none;
        }

        .salary-table td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .plus {
            color: #16a34a;
        }

        .minus {
            color: #dc2626;
        }

        .total {
            background: #0a0a0a;
            color: white;
            border-radius: 18px;
            padding: 18px;
            margin-top: 22px;
        }

        .total table {
            width: 100%;
        }

        .total td {
            font-size: 14px;
            font-weight: bold;
        }

        .total td:last-child {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: white;
        }

        .sign {
            margin-top: 38px;
            text-align: right;
        }

        .line {
            width: 150px;
            border-top: 1px solid #111827;
            margin-left: auto;
            margin-top: 100px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            justify-contente
            font-size: 10px;
            color: #9ca3af;
        }

    </style>
</head>

<body>
    <div class="page">
        <div class="hero">
            <div class="circle"></div>
            <table class="top-table">
                <tr>
                    <td>
                        <div class="brand">SlipSip</div>
                        <div class="sub">Sistem PayRroll Modern</div>
                    </td>
                    <td>
                        <div class="title">SLIP GAJI</div>
                        <div class="period">
                            @php
                            $namaBulan=[
                            1=>'Januari',
                            2=>'Februari',
                            3=>'Maret',
                            4=>'April',
                            5=>'Mei',
                            6=>'Juni',
                            7=>'Juli',
                            8=>'Agustus',
                            9=>'September',
                            10=>'Oktober',
                            11=>'November',
                            12=>'Desember'
                            ];
                            @endphp

                            {{ $namaBulan[$salary->bulan] }}
                            {{ $salary->tahun }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Nama</td>
                    <td class="value">{{ $salary->employee->name }}</td>

                    <td class="label">NIP</td>
                    <td class="value">{{ $salary->employee->nip }}</td>
                </tr>
                <tr>
                    <td class="label">Jabatan</td>
                    <td class="value">{{ $salary->employee->position ?? '-' }}</td>

                    <td class="label">Departemen</td>
                    <td class="value">{{ $salary->employee->department ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Pendapatan</div>
            <table class="salary-table">
                <tr>
                    <td>Gaji Pokok</td>
                    <td>Rp {{ number_format($salary->gaji_pokok,0,',','.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Makan</td>
                    <td class="plus">+ Rp {{ number_format($salary->tunjangan_makan,0,',','.') }}</td>
                </tr>

                <tr>
                    <td>Tunjangan Transportasi</td>
                    <td class="plus">+ Rp {{ number_format($salary->tunjangan_transportasi,0,',','.') }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Potongan</div>
            <table class="salary-table">
                <tr>
                    <td>Potongan</td>
                    <td class="minus">- Rp {{ number_format($salary->potongan,0,',','.') }}</td>
                </tr>
            </table>
        </div>

        <div class="total">
            <table>
                <tr>
                    <td>Gaji Bersih Diterima</td>
                    <td>Rp {{ number_format($salary->gaji_bersih,0,',','.') }}</td>
                </tr>
            </table>
        </div>

        <div class="sign">
            <p>Hormat Kami,</p>
            <p style="margin-top:5px;color:#6b7280;font-size:11px">
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </p>
            <div class="line"></div>
            <p style="margin-top:8px;font-weight:bold">HRD / Manager</p>
        </div>

        <div class="footer">
            Dokumen ini digenerate otomatis oleh sistem payroll. Tidak memerlukan tanda tangan basah.
            {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>

</html> --}}


{{-- <!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:DejaVu Sans,sans-serif;
            background:#f5f7fb;
            color:#111827;
            font-size:12px;
        }

        .page{
            padding:34px;
            position:relative;
            min-height:1020px;
        }


        table{
            width:100%;
            border-collapse:collapse;
        }

        .header-box{
            background:#3461ff;
            padding:32px;
            border-radius:28px;
            color:white;
            margin-bottom:20px;
        }

        .logo-wrap{
            width:56px;
            height:56px;
            background:rgba(255,255,255,.12);
            border-radius:16px;
            text-align:center;
            line-height:36px;
            font-size:24px;
            font-weight:bold;
            color:white;
        }

        .brand{
            font-size:22px;
            font-weight:bold;
        }

        .sub{
            margin-top:5px;
            color:rgba(255,255,255,.7);
            font-size:11px;
        }

        .slip{
            font-size:34px;
            font-weight:bold;
            letter-spacing:.04em;
        }

        .period{
            margin-top:10px;
            color:rgba(255,255,255,.75);
            font-size:12px;
        }

        .card{
            background:white;
            border-radius:24px;
            padding:24px;
            border:1px solid #eef1f6;
        }

        .section-title{
            font-size:10px;
            letter-spacing:.15em;
            text-transform:uppercase;
            color:#9ca3af;
            margin-bottom:18px;
        }

        .emp-name{
            font-size:22px;
            font-weight:bold;
        }

        .emp-role{
            margin-top:6px;
            color:#6b7280;
        }

        .divider{
            height:1px;
            background:#eef1f6;
            margin:20px 0;
        }

        .mini{
            margin-bottom:14px;
        }

        .mini p{
            font-size:10px;
            color:#9ca3af;
            text-transform:uppercase;
            margin-bottom:5px;
        }

        .mini span{
            font-weight:bold;
        }

        .takehome{
            background:#111827;
            color:white;
            padding:26px;
            border-radius:24px;
            margin-top:16px;
        }

        .takehome p{
            font-size:10px;
            color:rgba(255,255,255,.6);
            text-transform:uppercase;
            letter-spacing:.15em;
        }

        .takehome h1{
            margin-top:10px;
            font-size:22px;
        }

        .row{
            padding:16px 0;
            border-bottom:1px solid #f3f4f6;
        }

        .row:last-child{
            border:none;
        }

        .left{
            float:left;
        }

        .right{
            float:right;
            font-weight:bold;
        }

        .green{
            color:#16a34a;
        }

        .red{
            color:#dc2626;
        }

        .clear{
            clear:both;
        }

        .footer{
            position:absolute;
            left:34px;
            right:34px;
            bottom:20px;
            text-align:center;
            color:#9ca3af;
            font-size:10px;
            border-top:1px solid #e5e7eb;
            padding-top:18px;
        }

    </style>

</head>

<body>

    <div class="page">
        <!-- HERO -->
        <div class="header-box">
            <table>
                <tr>
                    <td>
                        <table style="width:auto">
                            <tr>
                                <td width="72">
                                    <div class="logo-wrap">S</div>
                                </td>

                                <td>
                                    <div class="brand">SlipSip</div>
                                    <div class="sub">Sistem Payroll Modern</div>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <td align="right">
                        <div class="slip">SLIP GAJI</div>
                        <div class="period">
                            @php
                            $namaBulan=[
                            1=>'Januari',
                            2=>'Februari',
                            3=>'Maret',
                            4=>'April',
                            5=>'Mei',
                            6=>'Juni',
                            7=>'Juli',
                            8=>'Agustus',
                            9=>'September',
                            10=>'Oktobet',
                            11=>'November',
                            12=>'Desember'
                            ];
                            @endphp
                            {{ $namaBulan[$salary->bulan] }}
                            {{ $salary->tahun }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <table>
            <tr>
                <td width="48%" valign="top">
                    <div class="card">
                        <div class="section-title">Pendapatan</div>
                        <div class="row">
                            <span class="left">Gaji Pokok</span>
                            <span class="right">Rp {{ number_format($salary->gaji_pokok,0,',','.') }}</span>
                            <div class="clear"></div>
                        </div>

                        <div class="row">
                            <span class="left">Tunjangan Makan</span>
                            <span class="right green">+ Rp {{ number_format($salary->tunjangan_makan,0,',','.') }}</span>
                            <div class="clear"></div>
                        </div>

                        <div class="row">
                            <span class="left">Transportasi</span>
                            <span class="right green">+ Rp {{ number_format($salary->tunjangan_transportasi,0,',','.') }}</span>
                            <div class="clear"></div>
                        </div>

                    </div>

                    <div style="height:16px"></div>

                    <div class="card">
                        <div class="section-title">Potongan</div>
                        <div class="row">
                            <span class="left">Potongan</span>
                            <span class="right red">- Rp {{ number_format($salary->potongan,0,',','.') }}</span>
                            <div class="clear"></div>
                        </div>
                    </div>
                </td>

                <td width="4%"></td>

                <!-- RIGHT -->

                <td width="48%" valign="top">
                    <div class="card">
                        <div class="section-title">Employee</div>
                        <div class="emp-name">{{ $salary->employee->name }}</div>
                        <div class="emp-role">{{ $salary->employee->position ?? '-' }}</div>
                        <div class="divider"></div>
                        <div class="mini">
                            <p>NIP</p>
                            <span>{{ $salary->employee->nip }}</span>
                         </div>
                        <div class="mini">
                            <p>Departemen</p>
                            <span>{{ $salary->employee->department ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="takehome">
                        <p>Gaji Bersih Diterima</p>
                        <h1>Rp {{ number_format($salary->gaji_bersih,0,',','.') }}</h1>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer">
            Dokumen dibuat otomatis oleh SlipSip Payroll • {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
        </div>
    </div>

</body>

</html> --}}

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<style>
body {
    margin: 0;
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    background: #ffffff;
}

.page {
    position: relative;
    padding: 40px 40px 40px 70px;
}

/* SIDEBAR & TOPBAR */
.left-bar {
    position: absolute;
    left: 0;
    top: 0;
    width: 30px;
    height: 100%;
    background: #e11d48;
}

.top-bar {
    position: absolute;
    top: 0;
    left: 0;
    height: 25px;
    width: 100%;
    background: #facc15;
}

/* HEADER */
.header td {
    vertical-align: top;
}

.company-name {
    font-size: 16px;
    font-weight: bold;
}

.company-sub {
    font-size: 11px;
    color: #6b7280;
}

.title {
    text-align: right;
}

.title h1 {
    margin: 0;
    font-size: 18px;
}

.title span {
    font-size: 11px;
    color: #ef4444;
}

.divider {
    border-bottom: 2px solid #6366f1;
    margin: 15px 0 20px;
}

/* CARD */
.card {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
    background: #f9fafb;
}

.info td {
    padding: 4px 0;
}

.label {
    color: #6b7280;
    width: 130px;
}

.value {
    font-weight: 500;
}

/* SECTION */
.section {
    margin-bottom: 20px;
}

.section-title {
    font-weight: bold;
    margin-bottom: 8px;
}

/* TABLE GAJI */
.salary {
    width: 100%;
    border-collapse: collapse;
}

.salary td {
    padding: 8px;
    border-bottom: 1px solid #e5e7eb;
}

.salary td:last-child {
    text-align: right;
}

.header-row {
    font-weight: bold;
    background: #f3f4f6;
}

.green-header {
    background: #d1fae5;
    color: #065f46;
}

.red-header {
    background: #fee2e2;
    color: #7f1d1d;
}

.plus {
    color: #16a34a;
}

.minus {
    color: #dc2626;
}

/* TOTAL BOX */
.total-box {
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    padding: 15px;
    background: #eef2ff;
}

.total-table td {
    padding: 6px;
}

.total-label {
    font-weight: bold;
    color: #4f46e5;
}

.total-value {
    text-align: right;
    font-weight: bold;
    font-size: 16px;
    color: #4f46e5;
}

/* TTD */
.ttd {
    margin-top: 40px;
    text-align: right;
}

.ttd-line {
    margin-top: 50px;
    border-top: 1px solid #111827;
    width: 150px;
    display: inline-block;
}

/* FOOTER */
.footer {
    margin-top: 30px;
    font-size: 10px;
    color: #9ca3af;
}

.footer td:last-child {
    text-align: right;
}

</style>
</head>

<body>
<div class="page">
<div class="left-bar"></div>
<div class="top-bar"></div>

<!-- HEADER -->
<table class="header">
<tr>
<td>
    <div class="company-name">PT. Nama Perusahaan</div>
    <div class="company-sub">Jl. Contoh Alamat No. 1, Kota, Indonesia</div>
    <div class="company-sub">Telp: (021) 000-0000 | hr@perusahaan.com</div>
</td>

<td class="title">
    <h1>SLIP GAJI</h1>
    <span>Periode:</span><br>

    @php
    $namaBulan = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];
    @endphp

    <b>{{ $namaBulan[$salary->bulan] }} {{ $salary->tahun }}</b>
</td>
</tr>
</table>

<div class="divider"></div>

<!-- INFO CARD -->
<div class="card">
<table class="info">
<tr>
<td class="label">Nama Karyawan</td>
<td>:</td>
<td class="value">{{ $salary->employee->name }}</td>

<td style="width:40px"></td>

<td class="label">NIK</td>
<td>:</td>
<td class="value">{{ $salary->employee->nik }}</td>
</tr>

<tr>
<td class="label">Jabatan</td>
<td>:</td>
<td class="value">{{ $salary->employee->position ?? '-' }}</td>

<td></td>

<td class="label">Departemen</td>
<td>:</td>
<td class="value">{{ $salary->employee->department ?? '-' }}</td>
</tr>
</table>
</div>

<!-- PENDAPATAN -->
<div class="section">
<div class="section-title">Pendapatan</div>
<table class="salary">
<tr class="header-row green-header">
<td>Komponen</td>
<td>Jumlah</td>
</tr>

<tr>
<td>Gaji Pokok</td>
<td>Rp {{ number_format($salary->gaji_pokok,0,',','.') }}</td>
</tr>

<tr>
<td>Tunjangan Makan</td>
<td class="plus">+ Rp {{ number_format($salary->tunjangan_makan,0,',','.') }}</td>
</tr>

<tr>
<td>Tunjangan Transportasi</td>
<td class="plus">+ Rp {{ number_format($salary->tunjangan_transportasi,0,',','.') }}</td>
</tr>
</table>
</div>

<!-- POTONGAN -->
<div class="section">
<div class="section-title">Potongan</div>
<table class="salary">
<tr class="header-row red-header">
<td>Komponen</td>
<td>Jumlah</td>
</tr>

<tr>
<td>Potongan</td>
<td class="minus">- Rp {{ number_format($salary->potongan,0,',','.') }}</td>
</tr>
</table>
</div>

<!-- TOTAL -->
<div class="total-box">
<table class="total-table">
<tr>
<td class="total-label">Gaji Bersih Diterima</td>
<td class="total-value">
Rp {{ number_format($salary->gaji_bersih,0,',','.') }}
</td>
</tr>
</table>
</div>

<!-- TTD -->
<div class="ttd">
<p>Hormat kami,</p>
<p style="font-size:11px; color:#6b7280;">
{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
</p>

<div class="ttd-line"></div>
<div><b>HRD / Manager</b></div>
</div>

<!-- FOOTER -->
<table class="footer">
<tr>
<td>
Dokumen ini digenerate otomatis oleh sistem payroll.<br>
Tidak memerlukan tanda tangan basah.
</td>

<td>
Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
</td>
</tr>
</table>

</div>
</body>
</html>