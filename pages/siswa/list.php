<style>
    td{
        width: 100px;
    }
</style>

<?php

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran_siswa');
include ROOTPATH . "/config/config.php";

$no = 1;

$result = mysqli_query($conn, "select * from siswa
join ortu_wali on siswa.id_ortu_wali = ortu_wali.id_ortu_wali
join kelas on siswa.id_kelas=kelas.id_kelas
join tingkat on kelas.id_tingkat = tingkat.id_tingkat
join program_keahlian on kelas.id_program_keahlian = program_keahlian.id_program_keahlian
join guru on kelas.kode_guru = guru.kode_guru"
);

?>

<div class="container">

    <h2> List siswa </h2>
    <a href="add.php">+ tambah siswa </a> <br><br>

    <table border="1" cellpadding="10" cellspasing="0">

    <thead>
        <tr>
            <td> No </td>
            <td> NIS </td>
            <td> Nama </td>
            <td> Jenis Kelamin </td>
            <td> Alamat </td>
            <td> ayah </td>
            <td> ibu </td>
            <td> Wali </td>
            <td> Pekerjaan ayah </td>
            <td> Pekerjaan ibu </td>
            <td> Pekerjaan wali </td>
            <td> Alamat ayah </td>
            <td> Alamat ibu </td>
            <td> Alamat Wali </td>
            <td> kelas </td>
            <td> Wali kelas </td>

        </tr>
    </thead>

<?php while($Siswa = mysqli_fetch_assoc($result)):?>

    
        
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($Siswa['nis'])?></td>
        <td><?= htmlspecialchars($Siswa['nama_siswa'])?></td>
        <td><?= htmlspecialchars($Siswa['jenis_kelamin'])?></td>
        <td><?= htmlspecialchars($Siswa['alamat'])?></td>
        <td ><?= !empty($Siswa['ayah']) ? htmlspecialchars($Siswa['ayah']) : '-' ?></td>
        <td><?= !empty($Siswa['ibu']) ?  htmlspecialchars($Siswa['ibu']): '-'?></td>
        <td><?= !empty($Siswa['wali']) ?  htmlspecialchars($Siswa['wali']): '-'?></td>
        <td><?= !empty($Siswa['Pekerjaan_ayah']) ?  htmlspecialchars($Siswa['pekerjaan_ayah']): '-'?></td>
        <td><?= !empty($Siswa['pekerjaan_ibu']) ?  htmlspecialchars($Siswa['pekerjaan_ibu']): '-'?></td>
        <td><?= !empty($Siswa['pekerjaan_Wali']) ?  htmlspecialchars($Siswa['pekerjaan_wali']): '-'?></td>
        <td><?= !empty($Siswa['alamat_ayah']) ?  htmlspecialchars($Siswa['alamat_ayah']): '-'?></td>
        <td><?= !empty($Siswa['alamat_ibu']) ?  htmlspecialchars($Siswa['alamat_ibu']): '-'?></td>
        <td><?= !empty($Siswa['alamat_wali']) ?  htmlspecialchars($Siswa['alamat_wali']): '-'?></td>
        <td><?= htmlspecialchars($Siswa['tingkat'])?></td>
        <td><?= htmlspecialchars($Siswa['nama_pengguna'])?></td>
    </tr>
    <?php endwhile;?>
    </table>
</div>
