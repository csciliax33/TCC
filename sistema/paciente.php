<?php
include_once "conexao/bd.php";
verificarSessao();

$busca = trim($_GET["busca"] ?? "");
$labelsPrioridade = [
    "normal" => "Atendimento Regular",
    "idoso" => "Idoso (60+ anos)",
    "gestante" => "Gestante",
    "pcd" => "Pessoa com Deficiência (PcD)",
    "lactante" => "Lactante / Colo",
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes - ClinFlow</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <a href="inicio.php" class="btn"
       style="margin-bottom: 16px;">← Voltar ao Painel
    </a>

    <h1>Gerenciamento de Pacientes</h1>

    <div class="lgpd-aviso">
        <strong>Conformidade LGPD (Lei nº 13.709/2018):</strong> 
                CPF e Histórico Clínico são criptografados com AES-256-CBC antes do armazenamento no banco de dados.
    </div>

    <?php if (isset($_GET["sucesso"])): ?>
        <div class="alerta-sucesso">Paciente cadastrado e protegido com sucesso!</div>
    <?php endif; ?>

    <div class="card-form">

        <h2>Cadastrar Novo Paciente</h2>

        <form action="conexao/pacienteCadastrar.php" method="POST">
            <div class="grid-2">
                <div>
                    <label>Nome Completo:</label>
                    <input type="text" name="nome" placeholder="Ex: Maria Clara Campos" required>
                </div>
                <div>
                    <label>CPF:</label>
                    <input type="text" name="cpf" placeholder="000.000.000-00" required>
                </div>
                <div>
                    <label>Telefone / WhatsApp:</label>
                    <input type="text" name="telefone" placeholder="(83) 99999-9999" required>
                </div>
                <div>
                    <label>E-mail:</label>
                    <input type="email" name="email" placeholder="paciente@email.com" required>
                </div>
            </div>

            <label>Prioridade Legal na Fila (Lei nº 10.048/2000):</label>

            <select name="prioridade_legal">
                <option value="normal">Atendimento Regular</option>
                <option value="idoso">Idoso (60+ anos)</option>
                <option value="gestante">Gestante</option>
                <option value="pcd">Pessoa com Deficiência (PcD)</option>
                <option value="lactante">Lactante / Pessoa com criança de colo</option>
            </select>

            <label>Histórico Médico / Observações Clínicas (Criptografado):</label>
            
            <textarea name="historico_medico" rows="3" 
                      placeholder="Alergias, medicamentos contínuos, observações..." required></textarea>
            
            <input type="submit" value="Cadastrar Paciente">
        </form>
    </div>

    <div class="card-form">
        <h2>Buscar Paciente</h2>
        <form action="paciente.php" method="GET" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="busca" value="<?php echo htmlspecialchars(
                $busca,
            ); ?>" 
                    placeholder="Digite o nome, e-mail ou CPF do paciente..." style="margin: 0; flex: 1;">

            <input type="submit" value="Buscar" style="margin: 0;">
            <?php if ($busca !== ""): ?>
                <a href="paciente.php" class="btn" style="background-color: var(--roxo-perigo);">Limpar</a>
            <?php endif; ?>
        </form>
    </div>

    <h2>Pacientes Cadastrados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Contato</th>
            <th>Prioridade Legal</th>
            <th>Histórico Médico</th>
            <th>Ações</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM paciente ORDER BY id DESC");
        $encontrados = 0;
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $cpfDec = descriptografarDado($row["cpf"]);
                $histDec = descriptografarDado($row["historico_medico"]);

                if ($busca !== "") {
                    $termo = mb_strtolower($busca, "UTF-8");
                    $matchNome =
                        mb_strpos(
                            mb_strtolower($row["nome"], "UTF-8"),
                            $termo,
                        ) !== false;
                    $matchEmail =
                        mb_strpos(
                            mb_strtolower($row["email"], "UTF-8"),
                            $termo,
                        ) !== false;
                    $matchCpf =
                        mb_strpos(mb_strtolower($cpfDec, "UTF-8"), $termo) !==
                        false;
                    if (!$matchNome && !$matchEmail && !$matchCpf) {
                        continue;
                    }
                }
                $encontrados++;
                $prioKey = $row["prioridade_legal"] ?? "normal";
                $prioLabel =
                    $labelsPrioridade[$prioKey] ?? "Atendimento Regular";
                $prioBadge =
                    $prioKey !== "normal"
                        ? "<span class='badge badge-prioridade'>$prioLabel</span>"
                        : "<span 
                                                        class='badge badge-concluido'>$prioLabel</span>";

                echo "<tr>
                        <td>{$row["id"]}</td>
                        <td><strong>" .
                    htmlspecialchars($row["nome"]) .
                    "</strong></td>
                        <td>" .
                    htmlspecialchars($cpfDec) .
                    "</td>
                        <td>" .
                    htmlspecialchars($row["telefone"]) .
                    "<br><small>" .
                    htmlspecialchars($row["email"]) .
                    "</small></td>
                        <td>{$prioBadge}</td>
                        <td>" .
                    htmlspecialchars($histDec) .
                    "</td>
                        <td>
                            <a href='conexao/pacienteExcluir.php?id={$row["id"]}' class='btn-excluir' 
                                onclick=\"return confirm('Deseja realmente excluir este paciente?')\">Excluir</a>
                        </td>
                      </tr>";
            }
        }
        if ($encontrados === 0) {
            echo "<tr><td colspan='7' style='text-align:center;'>Nenhum paciente encontrado.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
