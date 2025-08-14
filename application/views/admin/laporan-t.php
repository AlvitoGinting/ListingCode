<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Hasil Seleksi Teknis.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Hasil Seleksi Tenis</title>

</head>

<body>
    <table>
        <tr>
            <td colspan="8">Laporan Hasil Seleksi Teknis Atlet KONI Cabang Olahrgara Basket Dengan Kode Batch: <?= $kode_batch ?></td>
        </tr>
        <tr>
            <td colspan="8"></td>
        </tr>
    </table>
    <table border="1">
        <thead class="thead-light">
            <tr>
                <th>no.</th>
                <th>nama</th>
                <th><?= $c1['nama_kriteria']; ?></th>
                <th><?= $c2['nama_kriteria']; ?></th>
                <th><?= $c3['nama_kriteria']; ?></th>
                <th><?= $c4['nama_kriteria']; ?></th>
                <th><?= $c5['nama_kriteria']; ?></th>
                <th>Score</th>
                <th>Status</th>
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
                    <td><?= $s->nama ?></td>
                    <td align="center"><?= $s->c1 ?></td>
                    <td align="center"><?= $s->c2 ?></td>
                    <td align="center"><?= $s->c3 ?></td>
                    <td align="center"><?= $s->c4 ?></td>
                    <td align="center"><?= $s->c5 ?></td>
                    <td align="center"><?= $s->result2; ?></td>
                    <td align="center"><?= $status = ($s->pg == 1) ? "L" : "TL"; ?></td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
    </table>

</body>

</html>