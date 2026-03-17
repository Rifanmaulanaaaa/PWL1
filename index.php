<?php
include "Mahasiswa.php";
$mahasiswaTI1 = new Mahasiswa();
$mahasiswaTI1->setData('A11.2022.14457', 'rifan', 'Teknik
Informatika');
$mahasiswaTI2 = new Mahasiswa();
$mahasiswaTI2->setData('A11.2022.14458', 'maulana', 'Teknik
Informatika');
    echo "<h2>Data Mahasiswa:</h2>";
 $mahasiswaTI1->tampilData();
 $mahasiswaTI2->tampilData();