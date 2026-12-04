<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$nomeUsuario = $_SESSION["nome"] ?? "Usuário";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container painel-natal">
        <h1>Bem-vindo, <?= htmlspecialchars($nomeUsuario) ?>!</h1>

        <section class="cartao-festas">
            <h2>Feliz Natal e um Próspero Ano-Novo!</h2>
            <p>Que este fim de ano seja repleto de paz, alegria e novas conquistas para você e sua família!</p>
        </section>

        <div class="area-imagem">
            <img 
                src="natal.webp" 
                alt="Imagem temática de Natal celebrando as festas de fim de ano" 
                class="imagem-natal"
            >
        </div>

        <form action="logout.php" method="post">
            <button type="submit" class="btn-sair">Sair</button>
        </form>
    </main>
</body>
</html>