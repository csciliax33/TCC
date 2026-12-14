<?php
require_once __DIR__ . "/cliente.php";

$profissionais = mysqli_query(
    $conn,
    "SELECT nome, especialidade FROM profissional ORDER BY especialidade ASC, nome ASC",
);
if (!$profissionais) {
    error_log("Erro ao consultar profissionais para o cliente: " . mysqli_error($conn));
    http_response_code(500);
    exit("Não foi possível carregar a equipe da clínica.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profissionais - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-home cliente-area-pagina">
        <header class="cliente-pagina-topo">
            <a href="painel.php" class="cliente-voltar">← Voltar ao início</a>
            <a href="sair_cliente.php" class="cliente-sair-link">Sair</a>
        </header>
        <h1>Nossos profissionais</h1>
        <p class="cliente-pagina-intro">Conheça a equipe e as especialidades disponíveis na ClinFlow.</p>

        <?php if (mysqli_num_rows($profissionais) === 0): ?>
            <section class="cliente-formulario-card">
                <p>As informações dos profissionais estarão disponíveis em breve.</p>
            </section>
        <?php else: ?>
            <div class="cliente-lista-cards cliente-profissionais-grid">
                <?php while ($profissional = mysqli_fetch_assoc($profissionais)): ?>
                    <article class="cliente-profissional-card">
                        <span class="cliente-profissional-icone" aria-hidden="true">🩺</span>
                        <h2><?php echo htmlspecialchars($profissional["nome"]); ?></h2>
                        <p><?php echo htmlspecialchars($profissional["especialidade"]); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <a class="btn" href="agendamento.php" style="margin-top: 20px;">Agendar atendimento</a>
    </main>
</body>
</html>
