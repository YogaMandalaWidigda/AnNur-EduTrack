<html xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:w="urn:schemas-microsoft-com:office:word"
xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="UTF-8"/>
<title>Identitas Peserta Didik – {{ $s->nama_lengkap }}</title>
<style>
  @page { 
    size: A4 portrait; 
    margin: 2cm; 
  }
  * { box-sizing: border-box; }
  body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    color: #000;
    margin: 0; padding: 0;
  }
  .page {
    width: 100%;
    min-height: 25cm;
    position: relative;
    z-index: 1;
  }
  /* WATERMARK STYLE */
  .watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 500px;
    height: auto;
    opacity: 0.1; /* Transparansi watermark */
    z-index: -1;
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
    width: 100%;
  }
  .signature-box {
    float: right;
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
</style>
</head>
<body>

<div class="page">
  <!-- WATERMARK IMAGE -->
  @if($logoBase64)
    <img class="watermark" src="{{ $logoBase64 }}" />
  @endif

  <div class="header">
    <h1>Identitas Peserta Didik</h1>
  </div>

  <div class="content">
    <!-- Foto -->
    <div class="photo-box">
      <div style="margin-top: 1.8cm;">Foto<br/>3×4</div>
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
        <td>Nomor Induk</td>
        <td>:</td>
        <td>{{ $s->nomor_induk ?? '-' }}</td>
      </tr>
      <tr>
        <td>3.</td>
        <td>NISN</td>
        <td>:</td>
        <td>{{ $s->nisn ?? '-' }}</td>
      </tr>
      <tr>
        <td>4.</td>
        <td>Tempat, Tanggal Lahir</td>
        <td>:</td>
        <td>{{ $ttl }}</td>
      </tr>
      <tr>
        <td>5.</td>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>{{ $jk }}</td>
      </tr>
      <tr>
        <td>6.</td>
        <td>Anak ke</td>
        <td>:</td>
        <td>{{ $s->anak_ke ?? '-' }}</td>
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
        <td>10.</td>
        <td>Pekerjaan Orang Tua</td>
        <td>:</td>
        <td></td>
      </tr>
      <tr class="sub-row">
        <td></td>
        <td>&nbsp;&nbsp;&nbsp;- Ayah</td>
        <td>:</td>
        <td>{{ $s->pekerjaan_ayah ?? '-' }}</td>
      </tr>
      <tr class="sub-row">
        <td></td>
        <td>&nbsp;&nbsp;&nbsp;- Ibu</td>
        <td>:</td>
        <td>{{ $s->pekerjaan_ibu ?? '-' }}</td>
      </tr>
    </table>
  </div>

  <!-- Tanda Tangan -->
  <div class="signature-area">
    <div class="signature-box">
      <div class="city-date">Tulungagung, {{ date('d F Y') }}</div>
      <div>Kepala TK ISLAM AN-NUR Bungur</div>
      <div class="sign-name">
        {{ $kepalaSekolah }}<br/>
        <span style="font-weight:normal;">NIGTY. 19670526 200106 2 001</span>
      </div>
    </div>
  </div>
</div>
</body>
</html>
