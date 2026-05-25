<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"])) {
    header("Location: login.php?precisa_login=1");
    exit;
}

$cliente_id = $_SESSION["cliente_id"];
$id = $_GET["id"] ?? "";

if (empty($id)) {
    header("Location: meus_agendamentos.php");
    exit;
}

$sql = $conn->prepare(
    "SELECT *
     FROM agendamentos
     WHERE id = ?
     AND cliente_id = ?
     AND status IN ('pendente', 'confirmado')"
);

$sql->bind_param("ii", $id, $cliente_id);
$sql->execute();

$agendamento = $sql->get_result()->fetch_assoc();

if (!$agendamento) {
    header("Location: meus_agendamentos.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $novaData = $_POST["data_agendamento"] ?? "";
    $novoHorario = $_POST["horario"] ?? "";

    if (!empty($novaData) && !empty($novoHorario)) {
        $horarioBanco = strlen($novoHorario) === 5 ? $novoHorario . ":00" : $novoHorario;

        $verificar = $conn->prepare(
            "SELECT id
             FROM agendamentos
             WHERE funcionario_id = ?
             AND data_agendamento = ?
             AND horario = ?
             AND status IN ('pendente', 'confirmado')
             AND id <> ?"
        );

        $verificar->bind_param(
            "issi",
            $agendamento["funcionario_id"],
            $novaData,
            $horarioBanco,
            $id
        );

        $verificar->execute();

        if ($verificar->get_result()->num_rows > 0) {
            header("Location: reagendar_cliente.php?id=" . $id . "&erro=ocupado");
            exit;
        }

        $update = $conn->prepare(
            "UPDATE agendamentos
             SET data_agendamento = ?,
                 horario = ?,
                 status = 'pendente'
             WHERE id = ?
             AND cliente_id = ?"
        );

        $update->bind_param("ssii", $novaData, $horarioBanco, $id, $cliente_id);
        $update->execute();

        header("Location: meus_agendamentos.php?reagendado=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Reagendar | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">REAGENDAMENTO</p>

    <h1>Reagendar horário</h1>

    <?php if (isset($_GET["erro"])): ?>
      <div class="login-error">
        Este horário já está ocupado.
      </div>
    <?php endif; ?>

    <p class="login-text">
      Horário atual:
      <?php echo date("d/m/Y", strtotime($agendamento["data_agendamento"])); ?>
      às
      <?php echo substr($agendamento["horario"], 0, 5); ?>
    </p>

    <form method="POST" class="login-form">

      <input
        type="hidden"
        id="funcionario_id"
        value="<?php echo $agendamento["funcionario_id"]; ?>"
      >

      <div class="form-group">
        <label for="data_agendamento">Nova data disponível</label>

        <select name="data_agendamento" id="data_agendamento" required>
          <option value="">Carregando datas...</option>
        </select>
      </div>

      <div class="form-group">
        <label for="horario">Novo horário disponível</label>

        <select name="horario" id="horario" required>
          <option value="">Escolha uma data primeiro</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">
        Salvar reagendamento
      </button>

    </form>

  </section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const funcionario = document.getElementById("funcionario_id");
  const data = document.getElementById("data_agendamento");
  const horario = document.getElementById("horario");

  function resetHorarios() {
    horario.innerHTML = '<option value="">Escolha uma data primeiro</option>';
  }

  function carregarDatas() {
    const funcionarioId = funcionario.value;

    data.innerHTML = '<option value="">Carregando datas...</option>';

    fetch("backend/buscar_datas.php?funcionario_id=" + encodeURIComponent(funcionarioId))
      .then(response => response.json())
      .then(datas => {
        data.innerHTML = '<option value="">Selecione uma data</option>';

        if (!datas || datas.length === 0) {
          data.innerHTML = '<option value="">Nenhuma data disponível</option>';
          return;
        }

        datas.forEach(item => {
          const option = document.createElement("option");
          option.value = item.valor;
          option.textContent = item.texto;
          data.appendChild(option);
        });
      })
      .catch(() => {
        data.innerHTML = '<option value="">Erro ao carregar datas</option>';
      });
  }

  function carregarHorarios() {
    const funcionarioId = funcionario.value;
    const dataSelecionada = data.value;

    if (!funcionarioId || !dataSelecionada) {
      resetHorarios();
      return;
    }

    horario.innerHTML = '<option value="">Carregando horários...</option>';

    fetch(
      "backend/buscar_horarios.php?funcionario_id=" +
      encodeURIComponent(funcionarioId) +
      "&data=" +
      encodeURIComponent(dataSelecionada)
    )
      .then(response => response.json())
      .then(horarios => {
        horario.innerHTML = '<option value="">Selecione um horário</option>';

        if (!horarios || horarios.length === 0) {
          horario.innerHTML = '<option value="">Nenhum horário disponível</option>';
          return;
        }

        horarios.forEach(h => {
          const option = document.createElement("option");
          option.value = h;
          option.textContent = h;
          horario.appendChild(option);
        });
      })
      .catch(() => {
        horario.innerHTML = '<option value="">Erro ao carregar horários</option>';
      });
  }

  carregarDatas();
  data.addEventListener("change", carregarHorarios);
});
</script>

</body>
</html>