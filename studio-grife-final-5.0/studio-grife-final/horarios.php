<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $funcionario_id = $_POST["funcionario_id"] ?? "";
    $dias = $_POST["dias"] ?? [];
    $hora_inicio = $_POST["hora_inicio"] ?? "";
    $hora_fim = $_POST["hora_fim"] ?? "";

    if (empty($funcionario_id) || empty($dias) || empty($hora_inicio) || empty($hora_fim)) {
        $mensagem = "Preencha todos os campos.";
    } else {
        foreach ($dias as $dia) {
            $sql = $conn->prepare(
                "INSERT INTO horarios_funcionarios
                (funcionario_id, dia_semana, hora_inicio, hora_fim, ativo)
                VALUES (?, ?, ?, ?, 1)"
            );

            $sql->bind_param("isss", $funcionario_id, $dia, $hora_inicio, $hora_fim);
            $sql->execute();
        }

        header("Location: horarios.php?sucesso=1");
        exit;
    }
}

if (isset($_GET["excluir"])) {
    $id = $_GET["excluir"];

    $sql = $conn->prepare(
        "UPDATE horarios_funcionarios
         SET ativo = 0
         WHERE id = ?"
    );

    $sql->bind_param("i", $id);
    $sql->execute();

    header("Location: horarios.php?excluido=1");
    exit;
}

$filtroFuncionario = $_GET["funcionario_id"] ?? "";

$funcionarios = $conn->query(
    "SELECT id, nome
     FROM clientes
     WHERE cargo = 'funcionario'
     ORDER BY nome"
);

$funcionariosFiltro = $conn->query(
    "SELECT id, nome
     FROM clientes
     WHERE cargo = 'funcionario'
     ORDER BY nome"
);

$whereFiltro = "";

if (!empty($filtroFuncionario)) {
    $whereFiltro = "AND h.funcionario_id = " . intval($filtroFuncionario);
}

$horarios = $conn->query(
    "SELECT 
        h.id,
        h.funcionario_id,
        h.dia_semana,
        h.hora_inicio,
        h.hora_fim,
        c.nome AS funcionario
     FROM horarios_funcionarios h
     INNER JOIN clientes c ON c.id = h.funcionario_id
     WHERE h.ativo = 1
     $whereFiltro
     ORDER BY c.nome, h.hora_inicio, h.hora_fim,
     FIELD(h.dia_semana, 'Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado')"
);

$horariosAgrupados = [];

while ($h = $horarios->fetch_assoc()) {
    $chave = $h["funcionario_id"] . "_" . $h["hora_inicio"] . "_" . $h["hora_fim"];

    if (!isset($horariosAgrupados[$chave])) {
        $horariosAgrupados[$chave] = [
            "funcionario" => $h["funcionario"],
            "hora_inicio" => $h["hora_inicio"],
            "hora_fim" => $h["hora_fim"],
            "dias" => []
        ];
    }

    $horariosAgrupados[$chave]["dias"][] = [
        "id" => $h["id"],
        "dia" => $h["dia_semana"]
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Horários | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>

    <h1>Horários</h1>

    <p class="login-text">
      Configure os dias e horários disponíveis de cada funcionário.
    </p>

    <?php if (isset($_GET["sucesso"])): ?>
      <div class="login-success">
        Horário cadastrado com sucesso.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET["excluido"])): ?>
      <div class="login-success">
        Horário removido com sucesso.
      </div>
    <?php endif; ?>

    <?php if (!empty($mensagem)): ?>
      <div class="login-error">
        <?php echo htmlspecialchars($mensagem); ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="login-form">

      <div class="form-group">
        <label for="funcionario_id">Funcionário</label>

        <select name="funcionario_id" id="funcionario_id" required>
          <option value="">Selecione um funcionário</option>

          <?php while ($f = $funcionarios->fetch_assoc()): ?>
            <option value="<?php echo $f["id"]; ?>">
              <?php echo htmlspecialchars($f["nome"]); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Dias disponíveis</label>

        <div class="dias-checkbox">
          <label>
            <input type="checkbox" name="dias[]" value="Domingo">
            Domingo
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Segunda">
            Segunda
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Terça">
            Terça
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Quarta">
            Quarta
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Quinta">
            Quinta
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Sexta">
            Sexta
          </label>

          <label>
            <input type="checkbox" name="dias[]" value="Sábado">
            Sábado
          </label>
        </div>
      </div>

      <div class="form-group">
        <label for="hora_inicio">Hora de início</label>

        <input
          type="time"
          name="hora_inicio"
          id="hora_inicio"
          required
        >
      </div>

      <div class="form-group">
        <label for="hora_fim">Hora de fim</label>

        <input
          type="time"
          name="hora_fim"
          id="hora_fim"
          required
        >
      </div>

      <button type="submit" class="btn-submit">
        Cadastrar horário
      </button>

    </form>

    <h2>Horários cadastrados</h2>

    <form method="GET" class="login-form" style="margin-bottom: 28px;">

      <div class="form-group">
        <label for="filtro_funcionario">Filtrar por funcionário</label>

        <select name="funcionario_id" id="filtro_funcionario">
          <option value="">Todos os funcionários</option>

          <?php while ($filtro = $funcionariosFiltro->fetch_assoc()): ?>
            <option
              value="<?php echo $filtro["id"]; ?>"
              <?php if ($filtroFuncionario == $filtro["id"]) echo "selected"; ?>
            >
              <?php echo htmlspecialchars($filtro["nome"]); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <button type="submit" class="btn-submit">
        Filtrar horários
      </button>

      <a class="mini-action" href="horarios.php">
        Limpar filtro
      </a>

    </form>

    <?php if (empty($horariosAgrupados)): ?>
      <div class="login-error">
        Nenhum horário cadastrado.
      </div>
    <?php endif; ?>

    <?php foreach ($horariosAgrupados as $grupo): ?>

      <div class="perfil-preview">

        <div>
          <strong>
            <?php echo htmlspecialchars($grupo["funcionario"]); ?>
          </strong>

          <p>
            Horário:
            <?php echo substr($grupo["hora_inicio"], 0, 5); ?>
            às
            <?php echo substr($grupo["hora_fim"], 0, 5); ?>
          </p>

          <p>
            Dias:
          </p>

          <div class="admin-actions">

            <?php foreach ($grupo["dias"] as $dia): ?>

              <span class="mini-action">
                <?php echo htmlspecialchars($dia["dia"]); ?>
              </span>

            <?php endforeach; ?>

          </div>
        </div>

        <div class="admin-actions">

          <?php foreach ($grupo["dias"] as $dia): ?>

            <a
              class="mini-action danger"
              href="horarios.php?excluir=<?php echo $dia["id"]; ?>"
              onclick="return confirm('Deseja excluir este dia de horário?')"
            >
              Excluir <?php echo htmlspecialchars($dia["dia"]); ?>
            </a>

          <?php endforeach; ?>

        </div>

      </div>

    <?php endforeach; ?>

  </section>
</main>

</body>
</html>