<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif;">
    <?php foreach ($guru as $u) { ?>
    <?php } ?>
    <h3 align="center">DAFTAR PELAJARAN <?= $kelas ?> <br>
        TAHUN AJARAN <?= $tahun ?>
    </h3>
    <br>


    <table border="1" cellpadding="7" style="border-color: #FFA800;border-style: solid; width: 100%; border-collapse: collapse; border: 1px solid black;">
        <tr bgcolor="grey">
            <th width="15">NO</th>
            <th width="80">WAKTU</th>
            <th>SENIN</th>
            <th>SELASA</th>
            <th>RABU</th>
            <th>KAMIS</th>
            <th width="15">NO</th>
            <th width="80">WAKTU</th>
            <th>JUMAT</th>
            <th>SABTU</th>
        </tr>
        <tr align="center" bgcolor="#bdc3c7">
            <th>0</th>
            <th>06:45 - 07:00</th>
            <th colspan="4">BEL MASUK / PERSIAPAN KELAS / KEAGAMAAN</th>
            <th>0</th>
            <th>06:45 - 07:00</th>
            <th colspan="2">BEL MASUK / KEAGAMAAN</th>
        </tr>
        <tr align="center">
            <th>1</th>
            <th>07:00 - 07:35</th>
            <td><?= $sen1 ?></td>
            <td><?= $sel1 ?></td>
            <td><?= $rab1 ?></td>
            <td><?= $kam1 ?></td>
            <th>1</th>
            <th>07:00 - 07:35</th>
            <td><?= $jum1 ?></td>
            <td><?= $sab1 ?></td>
        </tr>
        <tr align="center">
            <th>2</th>
            <th>07:35 - 08:10</th>
            <td><?= $sen2 ?></td>
            <td><?= $sel2 ?></td>
            <td><?= $rab2 ?></td>
            <td><?= $kam2 ?></td>
            <th>2</th>
            <th>07:35 - 08:10</th>
            <td><?= $jum2 ?></td>
            <td><?= $sab2 ?></td>
        </tr>
        <tr align="center">
            <th>3</th>
            <th>08:10 - 08:45</th>
            <td><?= $sen3 ?></td>
            <td><?= $sel3 ?></td>
            <td><?= $rab3 ?></td>
            <td><?= $kam3 ?></td>
            <th>3</th>
            <th>08:10 - 08:45</th>
            <td><?= $jum3 ?></td>
            <td><?= $sab3 ?></td>
        </tr>
        <tr align="center">
            <th>4</th>
            <th>08:45 - 09:20</th>
            <td><?= $sen4 ?></td>
            <td><?= $sel4 ?></td>
            <td><?= $rab4 ?></td>
            <td><?= $kam4 ?></td>
            <th></th>
            <th>08:45 - 09:15</th>
            <th colspan="2" bgcolor="#bdc3c7">ISTIRAHAT</th>
        </tr>
        <tr align="center">
            <th></th>
            <th>09:20 - 09:50</th>
            <th colspan="4" bgcolor="#bdc3c7">ISTIRAHAT</th>
            <th>4</th>
            <th>09:15 - 09:50</th>
            <td><?= $jum4 ?></td>
            <td><?= $sab4 ?></td>
        </tr>
        <tr align="center">
            <th>5</th>
            <th>09:50 - 10:25</th>
            <td><?= $sen5 ?></td>
            <td><?= $sel5 ?></td>
            <td><?= $rab5 ?></td>
            <td><?= $kam5 ?></td>
            <th>5</th>
            <th>09:50 - 10:25</th>
            <td><?= $jum5 ?></td>
            <td><?= $sab5 ?></td>
        </tr>
        <tr align="center">
            <th>6</th>
            <th>10:25 - 11:00</th>
            <td><?= $sen6 ?></td>
            <td><?= $sel6 ?></td>
            <td><?= $rab6 ?></td>
            <td><?= $kam6 ?></td>
            <th>6</th>
            <th>10:25 - 11:00</th>
            <td><?= $jum6 ?></td>
            <td><?= $sab6 ?></td>
        </tr>
        <tr align="center">
            <th>7</th>
            <th>11:00 - 11:35</th>
            <td><?= $sen7 ?></td>
            <td><?= $sel7 ?></td>
            <td><?= $rab7 ?></td>
            <td><?= $kam7 ?></td>
            <th>7</th>
            <th>11:00 - 11:35</th>
            <td><?= $jum7 ?></td>
            <td><?= $sab7 ?></td>
        </tr>
        <tr align="center">
            <th>8</th>
            <th>11:35 - 12:10</th>
            <td><?= $sen8 ?></td>
            <td><?= $sel8 ?></td>
            <td><?= $rab8 ?></td>
            <td><?= $kam8 ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr align="center">
            <th colspan="10" bgcolor="grey">PULANG</th>
        </tr>
    </table>
    <br>
    <table width="100%" border="0">
        <tr>
            <td rowspan="5" width="80"></td>
            <td width="250">Mengetahui,</td>
            <td>&nbsp;</td>
            <td width="250">Palembang, <?= date('d F Y') ?></td>
        </tr>
        <tr>
            <td>Plt. Ka SDN 17 Palembang</td>
            <td></td>
            <td>Guru Kelas <?= $kelas ?></td>
        </tr>
        <tr>
            <td>&nbsp;<br><br><br></td>
            <td></td>
            <td></td>
        </tr>

        <tr align="left">
            <th>Hj. Ernawati M., S.Pd.</th>
            <th></th>
            <th><?= $nama_wali_kelas ?></th>
        </tr>
        <tr align="left">
            <th>NIP. 196211081991092001</th>
            <th></th>
            <th>NIP. <?= substr($this->uri->segment(3), 0, 18) ?></th>
        </tr>
    </table>
</body>

</html>