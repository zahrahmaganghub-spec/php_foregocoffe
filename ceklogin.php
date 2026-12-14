<?php

require 'function.php';

if(isset($_SESSION['login'])){
    //udah
} else {
    //belum login
    header('location:login.php');
}

?>