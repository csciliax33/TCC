<?php
session_start();
if (!isset($_SESSION["usuario_cliente"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Cliente - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-home">
        <header class="cliente-home-header">
            <a class="cliente-marca" href="painel.php" aria-label="ClinFlow - início">
                <img
                    class="cliente-marca-icone"
                    src="assets/clinflow-icone.png"
                    alt=""
                    aria-hidden="true"
                >
                <span>ClinFlow</span>
            </a>
            <nav class="cliente-header-links" aria-label="Navegação principal">
                <a href="#quem-somos">Quem somos</a>
                <span>Olá, <?php echo htmlspecialchars($_SESSION["usuario_cliente"]); ?></span>
                <a class="cliente-sair" href="sair_cliente.php">Sair</a>
            </nav>
        </header>

        <section class="cliente-atalhos" aria-label="Áreas do ClinFlow">
            <a class="cliente-atalho" href="paciente.php">
                <div class="cliente-atalho-cabecalho">
                    <span class="cliente-atalho-numero">1</span>
                    <span class="cliente-atalho-icone" aria-hidden="true">👤</span>
                </div>
                <div class="cliente-atalho-conteudo">
                    <h3>Paciente</h3>
                    <p>Cadastre informações e cuidados pensados para você.</p>
                </div>
            </a>
            <a class="cliente-atalho" href="agendamento.php">
                <div class="cliente-atalho-cabecalho">
                    <span class="cliente-atalho-numero">2</span>
                    <span class="cliente-atalho-icone" aria-hidden="true">🗓️</span>
                </div>
                <div class="cliente-atalho-conteudo">
                    <h3>Agendamento</h3>
                    <p>Encontre e agende opções de atendimento para sua saúde.</p>
                </div>
            </a>
            <a class="cliente-atalho" href="fila.php">
                <div class="cliente-atalho-cabecalho">
                    <span class="cliente-atalho-numero">3</span>
                    <span class="cliente-atalho-icone" aria-hidden="true">⏳</span>
                </div>
                <div class="cliente-atalho-conteudo">
                    <h3>Fila de espera</h3>
                    <p> Vizualize sua posição na fila e o tempo estimado de espera.</p>
                </div>
            </a>
            <a class="cliente-atalho" href="profissionais.php">
                <div class="cliente-atalho-cabecalho">
                    <span class="cliente-atalho-numero">4</span>
                    <span class="cliente-atalho-icone" aria-hidden="true">🩺</span>
                </div>
                <div class="cliente-atalho-conteudo">
                    <h3>Profissionais</h3>
                    <p>Conheça as áreas de cuidado da ClinFlow.</p>
                </div>
            </a>
        </section>

        <section class="cliente-banner" id="bem-vindo">
            <div class="cliente-banner-texto">
                <span class="cliente-etiqueta">Cuidado mais perto de você</span>
                <h1>Olá, <?php echo htmlspecialchars($_SESSION["usuario_cliente"]); ?>!</h1>
                <p>Atendimento acolhedor e acessibilidade digital para cuidar melhor da sua saúde.</p>
                <a href="#areas" class="cliente-banner-botao">Conheça nossas áreas <span aria-hidden="true">→</span></a>
            </div>
            <img src="assets/gummy-medico.png" alt="Mascote médico ClinFlow" class="cliente-banner-mascote">
            <span class="cliente-banner-decoracao" aria-hidden="true"></span>
        </section>

        <section class="cliente-areas" id="areas">
            <div class="cliente-secao-titulo">
                <span class="cliente-etiqueta">Cuidado para cada momento</span>
                <h2>Nossas áreas de atuação</h2>
                <p>Conheça algumas das especialidades disponíveis na ClinFlow.</p>
            </div>
            <div class="cliente-areas-grid">
                <article class="cliente-area-card">
                    <img
                        class="cliente-area-imagem"
                        src="assets/fisioterapia.png"
                        alt="Ilustração de uma sessão de fisioterapia"
                    >
                    <h3>Fisioterapia</h3>
                    <p>Movimento, reabilitação e qualidade de vida.</p>
                </article>
                <article class="cliente-area-card">
                    <img
                        class="cliente-area-imagem"
                        src="assets/cardiologia.jpg"
                        alt="Ilustração de atendimento em cardiologia"
                    >
                    <h3>Cardiologia</h3>
                    <p>Cuidados para a saúde do coração.</p>
                </article>
                <article class="cliente-area-card">
                    <img
                        class="cliente-area-imagem"
                        src="assets/odontologia.png"
                        alt="Ilustração de atendimento em odontologia"
                    >
                    <h3>Odontologia</h3>
                    <p>Saúde e bem-estar para o seu sorriso.</p>
                </article>
                <article class="cliente-area-card">
                    <img
                        class="cliente-area-imagem"
                        src="assets/clinica-geral.png"
                        alt="Ilustração de atendimento em clínica geral"
                    >
                    <h3>Clínica geral</h3>
                    <p>Atenção integral à sua saúde.</p>
                </article>
                <article class="cliente-area-card">
                    <img
                        class="cliente-area-imagem"
                        src="assets/psicologia.png"
                        alt="Ilustração de atendimento em psicologia"
                    >
                    <h3>Psicologia</h3>
                    <p>Acolhimento e cuidado com a saúde mental.</p>
                </article>
            </div>
        </section>

        <footer class="cliente-home-footer" id="quem-somos">
            <div>
                <a class="cliente-marca cliente-marca-rodape" href="painel.php">
                    <img
                        class="cliente-marca-icone"
                        src="assets/clinflow-icone.png"
                        alt=""
                        aria-hidden="true"
                    >
                    <span>ClinFlow</span>
                </a>
                <p>Cuidado inteligente, humano e acessível.</p>
            </div>
            <div class="cliente-footer-info">
                <strong>Quem somos</strong>
                <p>Conectamos pessoas a um cuidado em saúde mais simples e acolhedor.</p>
            </div>
            <a href="sair_cliente.php" class="cliente-footer-sair">Sair da conta <span aria-hidden="true">→</span></a>
        </footer>
    </main>
</body>
</html>
