<?php
include_once "conexao/bd.php";
verificarSessao();

$editando = false;
$profEdit = [
    "id" => "",
    "nome" => "",
    "registro_conselho" => "",
    "especialidade" => "",
    "telefone" => "",
    "paciente_id" => "",
];

if (isset($_GET["editar"])) {
    $idEdit = intval($_GET["editar"]);
    $resEdit = mysqli_query(
        $conn,
        "SELECT * FROM profissional WHERE id = $idEdit LIMIT 1",
    );
    if ($resEdit && mysqli_num_rows($resEdit) > 0) {
        $editando = true;
        $profEdit = mysqli_fetch_assoc($resEdit);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profissionais - ClinFlow</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <a href="inicio.php" class="btn" style="margin-bottom: 16px;">← Voltar ao Painel</a>
    <h1>Gerenciamento de Profissionais de Saúde</h1>

    <?php if (isset($_GET["sucesso"])): ?>
        <div class="alerta-sucesso">Profissional cadastrado com sucesso!</div>
    <?php elseif (isset($_GET["editado"])): ?>
        <div class="alerta-sucesso">Dados do profissional atualizados!</div>
    <?php endif; ?>

    <div class="card-form">
        <h2><?php echo $editando
            ? "Editar Profissional #{$profEdit["id"]}"
            : "Cadastrar Novo Profissional"; ?>
        </h2>

        <form action="<?php echo $editando
            ? "conexao/profissionalEditar.php"
            : "conexao/profissionalCadastrar.php"; ?>" method="POST">

            <?php if ($editando): ?>
                <input type="hidden" name="id" value="<?php echo $profEdit[
                    "id"
                ]; ?>">

            <?php endif; ?>

            <div class="grid-2">
                <div>
                    <label>Nome do Profissional:</label>
                    <input type="text" name="nome" value="<?php echo htmlspecialchars(
                        $profEdit["nome"],
                    ); ?>" placeholder="Dr(a). Nome Completo" required>
                </div>

                <div>
                    <label>Registro no Conselho:</label>
                    <input type="text" name="registro_conselho" value="<?php echo htmlspecialchars(
                        $profEdit["registro_conselho"],
                    ); ?>" placeholder="CRM-PB 1234 / CRO-PB 5678" required>
                </div>

                <div>
                    <label>Especialidade:</label>
                    <input type="text" name="especialidade" value="<?php echo htmlspecialchars(
                        $profEdit["especialidade"],
                    ); ?>" placeholder="Clínica Médica, Odontologia, Fisioterapia..." required>
                </div>

                <div>
                    <label>Telefone:</label>
                    <input type="text" name="telefone" value="<?php echo htmlspecialchars(
                        $profEdit["telefone"],
                    ); ?>" placeholder="(83) 99999-9999" required>
                </div>

            </div>

            <label>Paciente de Referência / Associado (Opcional):</label>
            <select name="paciente_id">
                <option value="0">-- Nenhum vínculo específico --</option>
                <?php
                $resPac = mysqli_query(
                    $conn,
                    "SELECT id, nome FROM paciente ORDER BY nome ASC",
                );
                if ($resPac) {
                    while ($pac = mysqli_fetch_assoc($resPac)) {
                        $sel =
                            $pac["id"] == $profEdit["paciente_id"]
                                ? "selected"
                                : "";
                        echo "<option value='{$pac["id"]}' $sel>{$pac["id"]} - " .
                            htmlspecialchars($pac["nome"]) .
                            "</option>";
                    }
                }
                ?>
            </select>

            <input type="submit" value="<?php echo $editando
                ? "Salvar Alterações"
                : "Cadastrar Profissional"; ?>">

            <?php if ($editando): ?>
                <a href="profissional.php" 
                    class="btn" 
                    style="background-color: var(--roxo-perigo);">Cancelar Edição
                </a>

            <?php endif; ?>
        </form>
    </div>

    <h2>Equipe Clínica Cadastrada</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Registro</th>
            <th>Especialidade</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php
        $res = mysqli_query(
            $conn,
            "SELECT * FROM profissional ORDER BY id DESC",
        );
        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$row["id"]}</td>
                        <td><strong>" .
                    htmlspecialchars($row["nome"]) .
                    "</strong></td>
                        <td>" .
                    htmlspecialchars($row["registro_conselho"]) .
                    "</td>
                        <td>" .
                    htmlspecialchars($row["especialidade"]) .
                    "</td>
                        <td>" .
                    htmlspecialchars($row["telefone"]) .
                    "</td>
                        <td>
                            <a href='profissional.php?editar={$row["id"]}' 
                            class='btn-editar'>Editar
                            </a>

                            <a href='conexao/profissionalExcluir.php?id={$row["id"]}' class='btn-excluir' 
                                onclick=\"return confirm('Deseja realmente excluir este profissional?')\">Excluir
                            </a>

                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>Nenhum profissional cadastrado.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
