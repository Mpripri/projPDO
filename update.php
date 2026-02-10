<?php
require 'banco/conexao.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_POST) {
    $stmt = $pdo->prepare(
        "UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id"
    );
    $stmt->execute([
        ':nome' => $_POST['nome'],
        ':email' => $_POST['email'],
        ':id' => $id
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Editar Usuário</h1>

    <form method="POST">
        <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>
        <input type="email" name="email" value="<?= $usuario['email'] ?>" required>

        <button class="btn" type="submit">Atualizar</button>
        <a href="index.php" class="btn btn-outline">Cancelar</a>
    </form>
</div>

</body>
</html>
