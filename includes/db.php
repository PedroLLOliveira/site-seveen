<?php
$host = 'localhost';
$db_name = 'loja_seveen';
$username = 'root';
$password = ''; // Senha do seu XAMPP (geralmente vazia)

try {
    // Usando PDO: é mais moderno e seguro que o mysqli
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERRO: Não foi possível conectar. " . $e->getMessage());
}
?>