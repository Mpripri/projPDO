<?php
require 'banco/conexao.php';

if ($_POST) {
    $stmt = $pdo->prepare(
        "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)"
    );
    $stmt->execute([
        ':nome' => $_POST['nome'],
        ':email' => $_POST['email']
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Novo Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Novo Usuário</h1>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>

        <button class="btn" type="submit">Salvar</button>
        <a href="index.php" class="btn btn-outline">Cancelar</a>
    </form>
</div>

</body>
</html>
