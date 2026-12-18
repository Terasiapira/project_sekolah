<?php
include('connection.php');

//saat menggunakan POST
$data = json_decode(file_get_contents('php://input'), true);

$query ="INSERT INTO siswa(name, class, level, del,ctm,mtm, dtm) VALUES (?, ?,?,0,NOW(),
NULL,NULL)";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    $name=$data['name'];
    $class=$data['class'];
    $level=$data['level'];

    mysqli_stmt_bind_param($stmt,'sss',$name,$class,$level);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['STATUS'=>'BERHASIL', 'PESAN'=>'DATA BERHASIL DISIMPAN', 'DATA'=>[]]);
    }else{
        echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'DATA GAGAL DISIMPAN','DATA'=>[]]);
    }
}else{
    echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'MASALAH KONEKSI', 'DATA'=>[]]);
}
?>