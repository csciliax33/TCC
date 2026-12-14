<?php
session_start();
if (isset($_SESSION["usuario_cliente"])) {
    header("Location: painel.php");
    exit();
}

$erro = $_GET["erro"] ?? "";
$sucesso = $_GET["sucesso"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Cliente - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-login-layout">
        <div class="card-login cliente-card-login">
            <h1 style="text-align: center; color: var(--roxo-principal);">Área do Cliente</h1>
            <p style="text-align: center; color: var(--texto-mutado);">Entre na sua conta ou crie um novo acesso.</p>

            <?php if ($erro): ?>
                <div class="alerta-erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div class="alerta-sucesso"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>

            <h2>Já tenho cadastro</h2>
            <form action="validar_cliente.php" method="POST">
                <label>E-mail:</label>
                <input type="email" name="usuario" placeholder="seu@email.com" required>

                <label>Senha:</label>
                <input type="password" name="senha" placeholder="Digite sua senha" required>

                <input type="submit" value="Entrar como Cliente" style="width: 100%; margin-top: 10px;">
            </form>

            <button
                class="btn cliente-cadastro-toggle"
                id="toggle-cadastro"
                type="button"
                aria-expanded="false"
                aria-controls="formulario-cadastro"
            >Criar login de cliente</button>

            <div id="formulario-cadastro" hidden>
                <hr style="border: none; border-top: 1px solid var(--roxo-suave); margin: 24px 0;">
                <h2>Criar novo cadastro</h2>
                <form action="cadastrar_cliente.php" method="POST">
                    <label>Nome:</label>
                    <input type="text" name="nome" required>

                    <label>E-mail:</label>
                    <input type="email" name="email" required>

                    <label>Senha:</label>
                    <input type="password" name="senha" minlength="6" required>

                    <input type="submit" value="Criar Login" style="width: 100%; margin-top: 10px;">
                </form>
            </div>

            <p style="text-align: center; margin-bottom: 0;">
                <a href="../sistema/" class="btn" style="background: var(--texto-mutado); margin-top: 18px;">
                    Voltar ao login do sistema
                </a>
            </p>
        </div>

        <div class="cliente-mascote" aria-label="Mascote médico da ClinFlow">
            <img src="assets/gummy-medico.png" alt="Mascote médico do ClinFlow">
        </div>
    </main>
    <script>
        const botaoCadastro = document.getElementById("toggle-cadastro");
        const formularioCadastro = document.getElementById("formulario-cadastro");

        botaoCadastro.addEventListener("click", function () {
            const aberto = botaoCadastro.getAttribute("aria-expanded") === "true";
            botaoCadastro.setAttribute("aria-expanded", String(!aberto));
            formularioCadastro.hidden = aberto;
            botaoCadastro.textContent = aberto ? "Criar login de cliente" : "Cancelar cadastro";
        });
    </script>
</body>
</html>
