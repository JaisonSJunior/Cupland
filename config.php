<?php
// Detecta se está rodando local (XAMPP) ou no servidor
$hostHttp = $_SERVER['HTTP_HOST'] ?? '';

if ($hostHttp === 'localhost' || $hostHttp === '127.0.0.1') {
    // ================= AMBIENTE LOCAL (XAMPP) =================
    $db_host = 'localhost';
    $db_name = 'cupland';
    $db_user = 'root';
    $db_pass = '';
} else {
    // ================= SERVIDOR INFINITYFREE =================
    // Dados dos seus prints:
    $db_host = 'sql102.infinityfree.com';
    $db_name = 'if0_40438600_cupland';
    $db_user = 'if0_40438600';
    $db_pass = 'ue9Fmm9asI'; // <-- coloque aqui a senha do MySQL
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Para debug, você pode TEMPORARIAMENTE descomentar a linha abaixo
    // echo 'Erro ao conectar ao banco: ' . $e->getMessage();
    die('Erro ao conectar ao banco de dados.');
}
