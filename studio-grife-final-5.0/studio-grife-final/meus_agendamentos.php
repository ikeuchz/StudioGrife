<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"])) {
    header("Location: login.php?precisa_login=1");
    exit;
}

$cliente_id = $_SESSION["cliente_id"];

$conn->query(
    "UPDATE agendamentos
     SET status = 'concluido'
     WHERE CONCAT(data_agendamento, ' ', horario) < NOW()
     AND status = 'confirmado'"
);

if (isset($_GET["cancelar"])) {
    $id = $_GET["cancelar"];

    $sql = $conn->prepare(
        "UPDATE agendamentos
         SET status = 'cancelado'
         WHERE id = ?
         AND cliente_id = ?
         AND status IN ('pendente', 'confirmado')"
    );

    $sql->bind_param("ii", $id, $cliente_id);
    $sql->execute();

    header("Location: meus_agendamentos.php?cancelado=1");
    exit;
}

$agendamentos = $conn->prepare(
    "SELECT 
        a.id,
        a.servico,
        a.valor_total,
        a.data_agendamento,
        a.horario,
        a.status,
        c.nome AS funcionario
     FROM agendamentos a
     LEFT JOIN clientes c ON c.id = a.funcionario_id
     WHERE a.cliente_id = ?
     ORDER BY a.data_agendamento DESC, a.horario DESC"
);

$agendamentos->bind_param("i", $cliente_id);
$agendamentos->execute();

$resultado = $agendamentos->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Meus agendamentos | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">CLIENTE</p>

    <h1>Meus agendamentos</h1>

    <p class="login-text">
      Veja seus horários reservados, status e histórico.
    </p>

    <?php if (isset($_GET["cancelado"])): ?>
      <div class="login-success">
        Agendamento cancelado com sucesso.
      </div>
    <?php endif; ?>

    <?php if ($resultado->num_rows === 0): ?>
      <div class="login-error">
        Você ainda não possui agendamentos.
      </div>
    <?php endif; ?>

    <?php while ($a = $resultado->fetch_assoc()): ?>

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
            Funcionário:
            <?php echo htmlspecialchars($a["funcionario"] ?? "Não definido"); ?>
          </p>

          <p>
            Data:
            <?php echo date("d/m/Y", strtotime($a["data_agendamento"])); ?>
            às
            <?php echo substr($a["horario"], 0, 5); ?>
          </p>

          <p>
  Status:
  <span class="status-badge status-<?php echo htmlspecialchars($a["status"]); ?>">
    <?php echo htmlspecialchars($a["status"]); ?>
  </span>
</p>
        </div>

        <?php if (in_array($a["status"], ["pendente", "confirmado"])): ?>

          <div class="admin-actions">

            <a
              class="mini-action"
              href="reagendar_cliente.php?id=<?php echo $a["id"]; ?>"
            >
              Reagendar
            </a>

            <a
              class="mini-action danger"
              href="meus_agendamentos.php?cancelar=<?php echo $a["id"]; ?>"
              onclick="return confirm('Deseja cancelar este agendamento?')"
            >
              Cancelar
            </a>

          </div>

        <?php endif; ?>

      </div>

    <?php endwhile; ?>

  </section>
</main>

</body>
</html>