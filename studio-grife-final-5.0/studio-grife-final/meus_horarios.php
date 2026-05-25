<?php
session_start();
require_once "backend/conexao.php";

if (
    !isset($_SESSION["cliente_id"]) ||
    !in_array($_SESSION["cliente_cargo"], ["funcionario", "admin"])
) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION["cliente_id"];

$conn->query(
    "UPDATE agendamentos
     SET status = 'concluido'
     WHERE CONCAT(data_agendamento, ' ', horario) < NOW()
     AND status = 'confirmado'"
);

$agendados = $conn->prepare(
    "SELECT *
     FROM agendamentos
     WHERE funcionario_id = ?
     AND status IN ('pendente', 'confirmado')
     ORDER BY data_agendamento, horario"
);

$agendados->bind_param("i", $id);
$agendados->execute();
$agenda = $agendados->get_result();

$historico = $conn->prepare(
    "SELECT *
     FROM agendamentos
     WHERE funcionario_id = ?
     AND status IN ('concluido', 'cancelado')
     ORDER BY data_agendamento DESC, horario DESC"
);

$historico->bind_param("i", $id);
$historico->execute();
$hist = $historico->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Meus horários | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">FUNCIONÁRIO</p>

    <h1>Meus horários</h1>

    <p class="login-text">
      Veja seus atendimentos pendentes, confirmados e o histórico de serviços.
    </p>

    <h2>Agendamentos ativos</h2>

    <?php if ($agenda->num_rows === 0): ?>
      <div class="login-error">
        Nenhum serviço agendado.
      </div>
    <?php endif; ?>

    <?php while ($a = $agenda->fetch_assoc()): ?>
      <div class="perfil-preview">

        <div>
          <strong>
            <?php echo htmlspecialchars($a["servico"]); ?>
          </strong>

          <p>
            Valor total:
            R$ <?php echo number_format($a["valor_total"], 2, ",", "."); ?>
          </p>

          <p>
            Cliente:
            <?php echo htmlspecialchars($a["nome"]); ?>
          </p>

          <p>
            Telefone:
            <?php echo htmlspecialchars($a["telefone"]); ?>
          </p>

          <p>
            Data:
            <?php echo date("d/m/Y", strtotime($a["data_agendamento"])); ?>
          </p>

          <p>
            Horário:
            <?php echo substr($a["horario"], 0, 5); ?>
          </p>

          <p>
            Status:
            <span class="status-badge status-<?php echo htmlspecialchars($a["status"]); ?>">
              <?php echo htmlspecialchars($a["status"]); ?>
            </span>
          </p>
        </div>

      </div>
    <?php endwhile; ?>

    <br>

    <h2>Histórico</h2>

    <?php if ($hist->num_rows === 0): ?>
      <div class="login-error">
        Nenhum histórico encontrado.
      </div>
    <?php endif; ?>

    <?php while ($h = $hist->fetch_assoc()): ?>
      <div class="perfil-preview">

        <div>
          <strong>
            <?php echo htmlspecialchars($h["servico"]); ?>
          </strong>

          <p>
            Valor total:
            R$ <?php echo number_format($h["valor_total"], 2, ",", "."); ?>
          </p>

          <p>
            Cliente:
            <?php echo htmlspecialchars($h["nome"]); ?>
          </p>

          <p>
            Telefone:
            <?php echo htmlspecialchars($h["telefone"]); ?>
          </p>

          <p>
            Data:
            <?php echo date("d/m/Y", strtotime($h["data_agendamento"])); ?>
          </p>

          <p>
            Horário:
            <?php echo substr($h["horario"], 0, 5); ?>
          </p>

          <p>
            Status:
            <span class="status-badge status-<?php echo htmlspecialchars($h["status"]); ?>">
              <?php echo htmlspecialchars($h["status"]); ?>
            </span>
          </p>
        </div>

      </div>
    <?php endwhile; ?>

  </section>
</main>

</body>
</html>