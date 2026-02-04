<?php

define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran_siswa');
include ROOTPATH . "/config/config.php";
?>

<center>
<h2> Add Tambahan </h2>

<form action="/pelanggaran_siswa/proses/siswa_proses.php">

    <input type="hidden" name="action" value="add"/>

    <tr>
        <td> <label> NIS </label></td>
        <td> <input type="text" name= "nis"></td>
    </tr>

    <tr>
        <td> <label > Nama Siswa </label></td>
        <td> <input type="text" name="nama_siswa"> </td>
    </tr>

    <datalist id="jenis_kelamin">
        <?php
            $query = mysqli_query($conn, "select distinct jenis_kelamin from siswa") ;
            while($jenis = mysqli_fetch_assoc($query)) {
        ?>
        <option value="<?= $jenis['jenis_kelamin']?>">
        <?php
            }
        ?>
    </datalist>

    <tr>
        <td> Jenis Kelamin : </td>
        <td><input type="text" list="jenis_kelamin" name="jenis"></td>
    </tr>

</form>


</center>