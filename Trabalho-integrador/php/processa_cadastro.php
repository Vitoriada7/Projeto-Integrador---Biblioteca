<?php
session_start();
require '../php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/cadastro.html');
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$cargo = trim($_POST['cargo'] ?? '');
$matricula = trim($_POST['matricula'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($nome === '' || $cargo === '' || $matricula === '' || $senha === '') {
    echo "<script>alert('Preencha todos os campos.'); history.back();</script>";
    exit();
}

$hash = password_hash($senha, PASSWORD_DEFAULT);
$nivel = (in_array(strtolower($cargo), ['administrador', 'admin'])) ? 'admin' : 'usuario';

$con = Conexao::getConexao();

// Verifica se já existe matrícula
$stmtCheck = $con->prepare("SELECT id_login FROM login WHERE matricula = ?");
$stmtCheck->bind_param("s", $matricula);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows > 0) {
    echo "<script>alert('Matrícula já cadastrada!'); history.back();</script>";
    exit();
}

// Inserir novo usuário
$stmt = $con->prepare("INSERT INTO login (nome, cargo, matricula, senha_hash, nivel) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $cargo, $matricula, $hash, $nivel);

if ($stmt->execute()) {
    echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='../html/login.html';</script>";
} else {
    echo "<script>alert('Erro ao cadastrar: " . htmlspecialchars($con->error) . "'); history.back();</script>";
}

$stmt->close();
$con->close();
?>