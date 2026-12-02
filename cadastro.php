<?php
session_start();
require 'conexao.php';
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['criar_conta'])) {
    $email = trim($_POST['email_novo'] ?? '');
    $senha = $_POST['senha_nova'] ?? '';
    $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $sobrenome = trim($_POST['sobrenome'] ?? '');
    $telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6 || strlen($cpf) !== 11 || strlen($telefone) !== 11 || $nome === '' || $sobrenome === '') {
        $mensagem = 'Confira os dados. CPF e telefone devem conter 11 números e a senha pelo menos 6 caracteres.';
    } else {
        try {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (email, senha, cpf, nome, sobrenome, telefone) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$email, $hash, $cpf, $nome, $sobrenome, $telefone]);
            $mensagem = 'Cadastro realizado! Você já pode entrar.';
        } catch (PDOException $e) {
            $mensagem = 'Este e-mail ou CPF já está cadastrado.';
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entrar'])) {
    $email = trim($_POST['email_login'] ?? '');
    $senha = $_POST['senha_login'] ?? '';
    $stmt = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $mensagem = 'Login realizado! Olá, ' . htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') . '.';
    } else {
        $mensagem = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Olhar Eficiente</title><link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="menu">
        <header>
            <nav>
                <a href="index.html">Home</a>
                <a href="atividades.html">Atividades</a>
                <a href="doacao.html">Doação</a>
                <a href="cadastro.php">Cadastro</a>
            </nav>
        </header>
    </div>
    <?php if ($mensagem !== ''): ?><p style="text-align:center;padding:20px;font-weight:bold;">
    <?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
    <section class="cadastro">
        <h1>Entrar</h1>
        <form class="formulario-cadastro" method="post" action="cadastro.php">
            <input type="email" name="email_login" placeholder="Email" required>
            <input type="password" name="senha_login" placeholder="Senha" required>
            <button type="submit" name="entrar" class="botao-enviar">Entrar</button>
        </form>
    </section>
    <section class="cadastro"><h2>Cadastrar Conta</h2>
        <form class="formulario-cadastro" method="post" action="cadastro.php">
            <input type="email" name="email_novo" placeholder="Email" required>
            <input type="password" name="senha_nova" placeholder="Senha (mín. 6 caracteres)" minlength="6" required>
            <input type="text" name="cpf" placeholder="CPF (11 números)" maxlength="11" pattern="\d{11}" title="Digite 11 números sem pontos ou traços" required>
            <input type="text" name="nome" placeholder="Nome" pattern="[A-Za-zÀ-ÿ\s]{2,}" title="Digite apenas letras" required>
            <input type="text" name="sobrenome" placeholder="Sobrenome" pattern="[A-Za-zÀ-ÿ\s]{2,}" title="Digite apenas letras" required>
            <input type="tel" name="telefone" placeholder="Telefone (DDD + número)" maxlength="11" pattern="\d{11}" title="Digite 11 números" required>
            <button type="submit" name="criar_conta" class="botao-enviar">Criar Conta</button>
        </form>
    </section>
</body>
</html>
