<?php
session_start();
require '../php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/login.html');
    exit();
}

$matricula = $_POST['matricula'] ?? '';
$senha = $_POST['senha'] ?? '';

if ($matricula === '' || $senha === '') {
    echo "<script>alert('Preencha todos os campos.'); history.back();</script>";
    exit();
}

$con = Conexao::getConexao();

// Buscar usuário
$stmt = $con->prepare("SELECT * FROM login WHERE matricula = ?");
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha_hash'])) {
        $_SESSION['id_login'] = $usuario['id_login'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['nivel'] = $usuario['nivel'];

        header("Location: ../html/inicio.php");
        exit();
    } else {
        echo "<script>alert('Senha incorreta!'); history.back();</script>";
    }
} else {
    echo "<script>alert('Usuário não encontrado!'); history.back();</script>";
}

$stmt->close();
$con->close();
?>