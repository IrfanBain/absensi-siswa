<?php
session_start();
require_once '../src/Models/Kehadiran.php';

if (!isset($_SESSION['role'])) die("Akses Ditolak");

$model = new Kehadiran();


$tglAwal = $_GET['awal'];
$tglAkhir = $_GET['akhir'];
$kelasId = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';

$listTanggal = [];
$periode = new DatePeriod(
    new DateTime($tglAwal),
    new DateInterval('P1D'),
    (new DateTime($tglAkhir))->modify('+1 day')
);
foreach ($periode as $date) {
    $listTanggal[] = $date->format('Y-m-d');
}


$rawData = $model->getRekapPeriode($tglAwal, $tglAkhir, $kelasId);


$rekapData = [];
foreach ($rawData as $row) {
    $idSiswa = $row->id_siswa;
    if (!isset($rekapData[$idSiswa])) {
        $rekapData[$idSiswa] = [
            'nis' => $row->nis,
            'nama' => $row->nama_siswa,
            'kelas' => $row->nama_kelas,
            'absensi' => []
        ];
    }
    if ($row->tanggal) {
        $rekapData[$idSiswa]['absensi'][$row->tanggal] = $row->status;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Rekap Absensi</title>
    <style>
        
        body { font-family: 'Times New Roman', serif; background: #525659; display: flex; justify-content: center; margin: 0; padding: 20px; }
        
       
        .page {
            background: white; 
            width: 297mm; 
            min-height: 210mm; 
            padding: 15mm;
            box-sizing: border-box;
            box-shadow: 0 0 10px rgba(0,0,0,0.3); 
            position: relative;
        }

      
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 16pt; letter-spacing: 1px; }
        .header h4 { margin: 5px 0; font-weight: normal; font-size: 12pt; }
        .header p { margin: 0; font-size: 10pt; font-style: italic; }

        .judul { text-align: center; margin-bottom: 15px; text-decoration: underline; font-weight: bold; font-size: 12pt; }
        .info-periode { margin-bottom: 10px; font-size: 11pt; }

        
        table { width: 100%; border-collapse: collapse; font-size: 9pt; table-layout: fixed; } /* Font diperkecil agar muat */
        th, td { border: 1px solid #000; padding: 4px 2px; text-align: center; vertical-align: middle; }
        th { background-color: #eee !important; font-weight: bold; -webkit-print-color-adjust: exact; }
        
       
        .col-no { width: 30px; }
        .col-nama { width: 180px; text-align: left; padding-left: 5px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
        .col-kelas { width: 60px; }
        .col-rekap { width: 25px; background-color: #f8f9fa; font-weight: bold; -webkit-print-color-adjust: exact; }

        
        .st-hadir { color: #006400; font-weight: bold; }
        .st-izin  { background-color: #fff3cd !important; color: #856404; font-weight: bold; -webkit-print-color-adjust: exact; }
        .st-sakit { background-color: #cff4fc !important; color: #055160; font-weight: bold; -webkit-print-color-adjust: exact; }
        .st-alpha { background-color: #f8d7da !important; color: #721c24; font-weight: bold; -webkit-print-color-adjust: exact; }
        
        
        .ttd { float: right; margin-top: 30px; text-align: center; width: 200px; page-break-inside: avoid; }

        
        .toolbar {
            position: fixed; top: 20px; right: 20px; background: white; padding: 10px; 
            border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); display: flex; gap: 10px; z-index: 9999;
        }
        .btn { padding: 8px 15px; text-decoration: none; color: white; font-family: sans-serif; font-size: 12px; border-radius: 4px; cursor: pointer; border: none; }
        .btn-print { background: #0d47a1; }
        .btn-back { background: #555; }

       
        @media print {
            @page { size: landscape; margin: 10mm; } 
            body { background: white; padding: 0; margin: 0; }
            .page { box-shadow: none; width: 100%; padding: 0; margin: 0; border: none; }
            .toolbar { display: none; } 
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="javascript:window.close()" class="btn btn-back">Tutup</a>
        <button onclick="window.print()" class="btn btn-print">Cetak PDF</button>
    </div>

    <div class="page">
        <div class="header">
            <h2>SMA NEGERI 1 DIGITAL</h2>
            <h4>PEMERINTAH PROVINSI DIGITAL</h4>
            <p>Jl. Pendidikan No. 123, Kota Coding, Telp: (021) 1234567</p>
        </div>

        <div class="judul">REKAPITULASI ABSENSI SISWA</div>
        
        <div class="info-periode">
            Periode: <b><?= date('d/m/Y', strtotime($tglAwal)) ?></b> s/d <b><?= date('d/m/Y', strtotime($tglAkhir)) ?></b>
        </div>

        <table>
            <thead>
                <tr>
                    <th rowspan="2" class="col-no">No</th>
                    <th rowspan="2" class="col-nama">Nama Siswa</th>
                    <th rowspan="2" class="col-kelas">Kelas</th>
                    
                    <th colspan="<?= count($listTanggal) ?>">Tanggal</th>
                    
                    <th colspan="4">Total</th>
                </tr>
                <tr>
                    <?php foreach($listTanggal as $tgl): ?>
                        <th style="font-size: 8pt; width: 20px;"><?= date('d', strtotime($tgl)) ?></th>
                    <?php endforeach; ?>
                    <th class="col-rekap">H</th>
                    <th class="col-rekap">I</th>
                    <th class="col-rekap">S</th>
                    <th class="col-rekap">A</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($rekapData)): ?>
                    <tr>
                        <td colspan="<?= count($listTanggal) + 7 ?>" style="padding: 20px;">Tidak ada data pada periode ini.</td>
                    </tr>
                <?php else: ?>
                    <?php 
                        $no=1; 
                        foreach($rekapData as $siswa): 
                            $totH = 0; $totI = 0; $totS = 0; $totA = 0;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="col-nama">
                            <?= $siswa['nama'] ?><br>
                            <span style="font-size: 8pt; color: #555;"><?= $siswa['nis'] ?></span>
                        </td>
                        <td><?= $siswa['kelas'] ?></td>

                        <?php foreach($listTanggal as $tgl): ?>
                            <?php 
                                $status = $siswa['absensi'][$tgl] ?? ''; 
                                $tampil = '';
                                $class = '';

                                if($status == 'Hadir') { $tampil = '&#10003;'; $class='st-hadir'; $totH++; } // Ceklis
                                elseif($status == 'Izin') { $tampil = 'I'; $class='st-izin'; $totI++; }
                                elseif($status == 'Sakit') { $tampil = 'S'; $class='st-sakit'; $totS++; }
                                elseif($status == 'Alpha') { $tampil = 'A'; $class='st-alpha'; $totA++; }
                                else { $tampil = '-'; $class = 'text-muted'; }
                            ?>
                            <td class="<?= $class ?>"><?= $tampil ?></td>
                        <?php endforeach; ?>

                        <td class="col-rekap"><?= $totH ?></td>
                        <td class="col-rekap"><?= $totI ?></td>
                        <td class="col-rekap"><?= $totS ?></td>
                        <td class="col-rekap"><?= $totA ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="ttd">
            <p>Kota Coding, <?= date('d F Y') ?></p>
            <p>Kepala Tata Usaha,</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">( Administrator )</p>
            <p>NIP. 19820312 201001 1 005</p>
        </div>
    </div>

</body>
</html>