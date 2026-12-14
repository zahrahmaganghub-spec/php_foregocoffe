<?php

session_start();

//Bikin koneksi
$c = mysqli_connect("localhost", "root", "","kasir");

//Login
if(isset($_POST["login"])){
    //initiate variable
    $username = $_POST["username"];
    $password = $_POST["password"];

    $check = mysqli_query($c, "SELECT * FROM user WHERE username='$username' and password='$password' ");
    $hitung = mysqli_num_rows($check);

    if($hitung>0){
        //Jika datanya ditemukan
        //Berhasil login

        $_SESSION['login'] = 'True';
        header('location:index.php');
    } else{
        //Data tidak ditemukan
        //Gagal login
        echo '
        <script>alert("Username atau Password salah");
        window.location.href="login.php"
        </script>
        ';
    }
}

if(isset($_POST['tambahbarang'])){
    $namaproduk = $_POST['namaproduk'];
    $deskripsi = $_POST['deskripsi'];
    $stock = $_POST['stock'];
    $harga = $_POST['harga'];

    $insert = mysqli_query($c, "insert into produk (namaproduk, deskripsi, harga, stock)values('$namaproduk' , '$deskripsi' , '$harga' , '$stock')");

    if($insert){
        header('location:stock.php');
    } else{
        echo '
        <script>alert("Gagal Menambahkan Barang Baru");
        window.location.href="stock.php"
        </script>
        ';
    }
};


if (isset($_POST['tambahpelanggan'])){
    $namapelanggan = $_POST['namapelanggan'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];

    $insert = mysqli_query($c, "insert into pelanggan (namapelanggan, notelp, alamat)values('$namapelanggan' , '$notelp' , '$alamat')");

    if($insert){
        header('location:pelanggan.php');
    } else{
        echo '
        <script>alert("Gagal Menambahkan Pelanggan Baru");
        window.location.href="pelanggan.php"
        </script>
        ';
    }
};

if (isset($_POST['tambahpesanan'])){
    $idpelanggan = $_POST['idpelanggan'];

    $insert = mysqli_query($c, "insert into pesanan (idpelanggan)values('$idpelanggan')");

    if($insert){
        header('location:index.php');
    } else{
        echo '
        <script>alert("Gagal Menambahkan Pesanan Baru");
        window.location.href="index.php"
        </script>
        ';
    }
};




if (isset($_POST['addproduk'])){
    $idproduk = $_POST['idproduk'];
    $idp = $_POST['idp'];
    $qty = $_POST['qty'];  //jumlah

    $insert = mysqli_query($c, "insert into detailpesanan (idpesanan,idproduk,qty)values('$idp','$idproduk','$qty')");

    if($insert){
        header('location:view.php?='.$idp);
    } else{
        echo '
        <script>alert("Gagal Menambahkan Pesanan Baru");
        window.location.href="view.php?="'.$idp.'
        </script>
        ';
    }
};

?>