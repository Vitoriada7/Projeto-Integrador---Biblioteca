<?php
session_start();
if (!isset($_SESSION['id_login'])) {
    header("Location: ../html/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de biblioteca</title>
    <link rel="stylesheet" href="../css/global.css">
</head>
<body>
    <h1>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['nome']); ?>!</h1>
    <p>Nível de acesso: <?php echo htmlspecialchars($_SESSION['nivel']); ?></p>
    <a href="../php/logout.php">Sair</a>
</body>
</html>