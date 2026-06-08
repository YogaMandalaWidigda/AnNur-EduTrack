<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<title>Identitas Peserta Didik – {{ $s->nama_lengkap }}</title>
<style>
  @page { size: A4 portrait; margin: 2cm; }
  * { box-sizing: border-box; }
  body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    color: #000;
    background: #fff;
    margin: 0; padding: 0;
  }
  .page {
    width: 100%;
    min-height: 25cm;
    position: relative;
  }
  .header {
    text-align: center;
    border-bottom: 3px double #000;
    padding-bottom: 10px;
    margin-bottom: 24px;
  }
  .header h1 {
    font-size: 16pt;
    font-weight: bold;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin: 0;
  }
  .content {
    position: relative;
  }
  .photo-box {
    position: absolute;
    top: 0;
    right: 0;
    width: 3.5cm;
    height: 4.5cm;
    border: 1.5px solid #000;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 9pt;
    color: #666;
    text-align: center;
    background: #f9f9f9;
  }
  table.identity {
    width: calc(100% - 4cm);
    border-collapse: collapse;
  }
  table.identity tr td {
    padding: 5px 4px;
    vertical-align: top;
    font-size: 11.5pt;
  }
  table.identity tr td:nth-child(1) {
    width: 0.8cm;
    text-align: right;
    white-space: nowrap;
    padding-right: 6px;
  }
  table.identity tr td:nth-child(2) {
    width: 5.5cm;
    font-weight: normal;
  }
  table.identity tr td:nth-child(3) {
    width: 0.4cm;
    text-align: center;
  }
  table.identity tr td:nth-child(4) {
    font-weight: normal;
  }
  .sub-row td {
    padding-top: 2px !important;
    padding-bottom: 2px !important;
  }
  .signature-area {
    margin-top: 40px;
    display: flex;
    justify-content: flex-end;
  }
  .signature-box {
    text-align: center;
    width: 8cm;
  }
  .signature-box .city-date {
    margin-bottom: 4px;
  }
  .signature-box .sign-name {
    margin-top: 72px;
    font-weight: bold;
    border-top: 1px solid #000;
    padding-top: 4px;
  }
  @media print {
    body { margin: 0; }
    .no-print { display: none; }
  }
</style>
</head>
<body>

<div class="no-print" style="background:#fef3c7;padding:12px 20px;text-align:center;font-family:Arial,sans-serif;font-size:13px;margin-bottom:16px;">
  <strong>Pratinjau Identitas Peserta Didik</strong> — 
  <a href="javascript:window.print()" style="color:#0d9488;font-weight:bold;text-decoration:none;">🖨️ Cetak / Simpan PDF</a>
  &nbsp;|&nbsp;
  <a href="javascript:history.back()" style="color:#64748b;">← Kembali</a>
</div>

<div class="page">
  <div class="header">
    <h1>Identitas Peserta Didik</h1>
  </div>

  <div class="content">
    <!-- Foto -->
    <div class="photo-box">
      <span>Foto<br/>3×4</span>
    </div>

    <!-- Tabel Data -->
    <table class="identity">
      <tr>
        <td>1.</td>
        <td>Nama Peserta Didik</td>
        <td>:</td>
        <td><strong>{{ $s->nama_lengkap ?? '-' }}</strong></td>
      </tr>
      <tr>
        <td>2.</td>
        <td>Nama Panggilan</td>
        <td>:</td>
        <td>{{ $s->nama_panggilan ?? '-' }}</td>
      </tr>
      <tr>
        <td>3.</td>
        <td>Nomor Induk</td>
        <td>:</td>
        <td>{{ $s->nomor_induk ?? '-' }}</td>
      </tr>
      <tr>
        <td>4.</td>
        <td>NISN</td>
        <td>:</td>
        <td>{{ $s->nisn ?? '-' }}</td>
      </tr>
      <tr>
        <td>5.</td>
        <td>Tempat, Tanggal Lahir</td>
        <td>:</td>
        <td>{{ $ttl }}</td>
      </tr>
      <tr>
        <td>6.</td>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>{{ $jk }}</td>
      </tr>
      <tr>
        <td>7.</td>
        <td>Agama</td>
        <td>:</td>
        <td>{{ $s->agama ?? '-' }}</td>
      </tr>
      <tr>
        <td>8.</td>
        <td>Alamat Rumah</td>
        <td>:</td>
        <td>{{ $alamat ?: '-' }}</td>
      </tr>
      <tr>
        <td>9.</td>
        <td>Kelas / Kelompok</td>
        <td>:</td>
        <td>{{ $kelasNama }} &nbsp;|&nbsp; {{ $kelasGrup }}</td>
      </tr>
      <tr>
        <td>10.</td>
        <td>Tahun Ajaran</td>
        <td>:</td>
        <td>{{ $tahunAjaran }} &nbsp;–&nbsp; {{ $semester }}</td>
      </tr>
      <tr>
        <td>11.</td>
        <td>Orang Tua</td>
        <td>:</td>
        <td></td>
      </tr>
      <tr class="sub-row">
        <td></td>
        <td>&nbsp;&nbsp;&nbsp;- Ayah</td>
        <td>:</td>
        <td>{{ $s->nama_ayah ?? '-' }}</td>
      </tr>
      <tr class="sub-row">
        <td></td>
        <td>&nbsp;&nbsp;&nbsp;- Ibu</td>
        <td>:</td>
        <td>{{ $s->nama_ibu ?? '-' }}</td>
      </tr>
      <tr>
        <td>12.</td>
        <td>Nomor Telepon</td>
        <td>:</td>
        <td>{{ $s->no_hp ?? '-' }}</td>
      </tr>
    </table>
  </div>

  <!-- Tanda Tangan -->
  <div class="signature-area">
    <div class="signature-box">
      <div class="city-date">................., ...................</div>
      <div>{{ $kepalaSekolah }}</div>
      <div class="sign-name">
        ________________________________<br/>
        NIP. ................................
      </div>
    </div>
  </div>
</div>

<script>
  // Auto-open print dialog ketika halaman selesai dimuat
  window.addEventListener("load", function() {
    // Tunda sedikit agar rendering selesai
    setTimeout(function() { /* window.print(); */ }, 500);
  });
</script>
</body>
</html>
