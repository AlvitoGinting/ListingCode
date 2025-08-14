<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Hasil Seleksi Pengalaman.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Hasil Seleksi Pengalaman</title>

</head>

<body>
    <table>
        <tr>
            <td colspan="8">Laporan Hasil Seleksi Pengalaman Atlet KONI Cabang Olahrgara Basket Dengan Kode Batch: <?= $kode_batch ?></td>
        </tr>
        <tr>
            <td colspan="8"></td>
        </tr>
    </table>
    <table border="1">
        <thead class="thead-light">
            <tr>
                <th>no.</th>
                <th>status berkas</th>
                <th>nama</th>
                <th><?= $c1['nama_kriteria']; ?></th>
                <th><?= $c2['nama_kriteria']; ?></th>
                <th><?= $c3['nama_kriteria']; ?></th>
                <th><?= $c4['nama_kriteria']; ?></th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $rank = 1;
            foreach ($seleksi as $s) {
            ?>
                <tr>
                    <td align="center"><?php echo $no++ ?></td>
                    <td align="center"><?= $stts = ($s->berkas == 0) ? "non-valid" : "valid"; ?></td>
                    <td><?= $s->nama ?></td>
                    <td align="center"><?= $s->nilai ?></td>
                    <td align="center"><?= $s->pengalaman ?>x</td>
                    <td align="center"><?= $s->prestasi ?></td>
                    <td align="center"><?= $s->turnament ?></td>
                    <td align="center"><?= $s->result; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
    </table>

</body>

</html>