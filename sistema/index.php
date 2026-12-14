<?php
session_start();
if (isset($_SESSION["usuario"])) {
    header("Location: inicio.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ClinFlow | Gestão de Atendimentos</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="card-login">
        <div style="text-align: center; margin-bottom: 10px;">
            <span class="badge badge-confirmado" 
                  style="font-size: 13px; padding: 6px 14px;">ClinFlow • Saúde Inteligente
            </span>
        </div>
        <h1 style="text-align: center; color: var(--roxo-principal); margin-top: 6px; margin-bottom: 8px; font-size: 30px;"
            >Acesso ao ClinFlow
        </h1>
        <p style="text-align: center; color: var(--texto-mutado); margin-top: 0; margin-bottom: 24px; font-size: 15px;"
           >Sistema integrado de agendamento, fila e gestão de clínicas
        </p>
        
        <?php if (isset($_GET["erro"])): ?>
            <div class="alerta-erro">
                Usuário ou senha incorretos!
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["expirado"])): ?>
            <div class="alerta-erro">
                Sua sessão expirou por inatividade (LGPD). Faça login novamente!
            </div>
        <?php endif; ?>

        <form action="conexao/validar_login.php" method="POST">
            <label>Entrar como:</label>
            <div class="opcoes-login">
                <label class="opcao-login">
                    <input type="radio" name="tipo_acesso" value="administrador" checked>
                    <span>Administrador</span>
                </label>
                <label class="opcao-login">
                    <input type="radio" name="tipo_acesso" value="cliente" id="acesso-cliente">
                    <span>Cliente</span>
                </label>
            </div>

            <label>Usuário ou E-mail:</label>
            <input type="text" name="usuario" placeholder="admin ou recepcao@clinflow.com.br" required>
            
            <label>Senha:</label>
            <input type="password" name="senha" placeholder="Digite sua senha" required>
            
            <input type="submit" value="Entrar no Sistema" style="width: 100%; margin-top: 10px; padding: 14px; font-size: 16px;">
        </form>
        <p style="text-align: center; font-size: 12px; color: var(--texto-mutado); margin-top: 18px; margin-bottom: 0;">
            Acesso padrão: <strong>admin</strong> | Senha: <strong>0307</strong>
        </p>
    </div>
    <script>
        document.getElementById("acesso-cliente").addEventListener("change", function () {
            if (this.checked) {
                window.location.href = "../cliente/login.php";
            }
        });
    </script>
</body>
</html>
