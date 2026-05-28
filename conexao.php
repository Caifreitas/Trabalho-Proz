<?php
$host = "localhost";
$user = "root";
$password = "aluno";
$database = "banco_noite";

$conn = mysqli_connect($host, $user, $password, $database);
if (!conn) {
    die("Erro de conexão: ", mysqli_connect_error());
}

?>