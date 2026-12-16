<?php

require_once __DIR__. "/../config.php";

class Register{
    public $mysqli;
    function __construct()
    {
        $this->mysqli = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );
    }

    function register(){
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $nama = $_POST['nama'];

        if(empty($user) || empty($pass) ||empty($nama)){
            echo "<script>alert('Data tidak boleh kosong');</script>";
            return;
        }

        $sql = "SELECT username FROM user WHERE username = ?";
        $query = $this->mysqli->prepare($sql);
        $query->bind_param("s", $user);
        $query->execute();
        $result = $query->get_result();

        if($result->num_rows >0){
             echo "<script>alert('Data tidak boleh kosong');</script>";
        }else{
            $pass = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO user (username, password, nama)
            VALUES (?,?,?)";
            $query = $this->mysqli->prepare($sql);
             $query->bind_param("sss", $user, $pass, $nama);
            if ($query->execute()) {

                echo "<script>
                alert('Register Berhasil');
                window.location.href = 'loginForm.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Register gagal');</script>";
            }    
        }
    }
}
?>