<?php
require 'index.php';
require 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];
$erro = '';

$sql = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header('Location: index.php');
    exit;
}

$email = $usuario['email'];
$senha = $usuario['senha'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } elseif (!filter_var($senha, FILTER_VALIDATE_FLOAT)) {
        $erro = 'Por favor, informe uma senha válida.';
    } else {
        $sql = "UPDATE usuarios SET email = :email, senha = :senha WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute(['email' => $email,'senha' => $senha, 'id' => $id]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $erro = 'Esse email já está cadastrado.';
            } else {
                $erro = 'Erro ao atualizar: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <div class="container">
        <h1>Editar Usuário</h1>

        <?php if ($erro): ?>
            <p class="error"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form action="update.php?id=<?= $id ?>" method="post">
            <label for="nome">Email:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required />

            <label for="email">Senha:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required />

            <button type="submit">Atualizar</button>
        </form>

        <a href="index.php" class="back">⬅️ Voltar</a>
    </div>
</body>
</html>