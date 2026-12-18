<?php
    $host='localhost';
    $user='root';
    $pass='';
    $db='sekolah';
    $port=3307;


    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
    $conn=mysqli_connect($host,$user,$pass,$db,$port);

    if(mysqli_connect_errno()){
        //echo 'error';
    }else{
        //echo 'berhasil';
    }

?>