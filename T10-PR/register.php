<?php

require_once "config.php";
class Register{
    public $mysqli;

    function __construct(){
        $this->mysqli = mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    }
    function register(){
       $user = $_POST['username']; 
       $pass = $_POST['password']; 
       $nama = $_POST['nama']; 
    }
}
?>