<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

$conn->query(
    "UPDATE agendamentos
     SET status = 'concluido'
     WHERE CONCAT(data_agendamento, ' ', horario) < NOW()
     AND status = 'confirmado'"
);

if (isset($_GET["status"]) && isset($_GET["id"])) {
    $id = $_GET["id"];
    $status = $_GET["status"];

    $permitidos = ["pendente", "confirmado", "concluido", "cancelado"];

    if (in_array($status, $permitidos)) {
        $sql = $conn->prepare(
            "UPDATE agendamentos
             SET status = ?
             WHERE id = ?"
        );

        $sql->bind_param("si", $status, $id);
        $sql->execute();

        header("Location: agendamentos_admin.php?sucesso=1");
        exit;
    }
}

$busca = trim($_GET["busca"] ?? "");
$filtroStatus = $_GET["filtro"] ?? "";

$whereArray = [];

if (!empty($filtroStatus)) {
    $whereArray[] =
        "a.status = '" .
        $conn->real_escape_string($filtroStatus) .
        "'";
}

if (!empty($busca)) {
    $texto = $conn->real_escape_string($busca);

    $whereArray[] = "
        (
            a.nome LIKE '%$texto%'
            OR a.telefone LIKE '%$texto%'
            OR a.servico LIKE '%$texto%'
            OR c.nome LIKE '%$texto%'
        )
    ";
}

$where = "";

if (count($whereArray) > 0) {
    $where = "WHERE " . implode(" AND ", $whereArray);
}

$agendamentos = $conn->query(
    "SELECT 
        a.id,
        a.nome AS cliente,
        a.telefone,
        a.servico,
        a.valor_total,
        a.data_agendamento,
        a.horario,
        a.status,
        c.nome AS funcionario
     FROM agendamentos a
     LEFT JOIN clientes c ON c.id = a.funcionario_id
     $where
     ORDER BY a.data_agendamento DESC, a.horario DESC"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Agendamentos | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>

    <h1>Agendamentos</h1>

    <p class="login-text">
      Visualize, confirme, cancele ou reagende os atendimentos.
    </p>

    <div class="admin-actions" style="margin-bottom: 24px;">

      <a class="mini-action" href="agendamentos_admin.php">
        Todos
      </a>

      <a class="mini-action" href="agendamentos_admin.php?filtro=pendente">
        Pendentes
      </a>

      <a class="mini-action" href="agendamentos_admin.php?filtro=confirmado">
        Confirmados
      </a>

      <a class="mini-action success" href="agendamentos_admin.php?filtro=concluido">
        Concluídos
      </a>

      <a class="mini-action danger" href="agendamentos_admin.php?filtro=cancelado">
        Cancelados
      </a>

    </div>

    <form method="GET" class="login-form" style="margin-bottom: 28px;">

      <?php if (!empty($filtroStatus)): ?>
        <input
          type="hidden"
          name="filtro"
          value="<?php echo htmlspecialchars($filtroStatus); ?>"
        >
      <?php endif; ?>

      <div class="form-group">

        <input
          type="text"
          name="busca"
          placeholder="Pesquisar cliente, telefone, serviço ou funcionário"
          value="<?php echo htmlspecialchars($busca); ?>"
        >

      </div>

      <button type="submit" class="btn-submit">
        Pesquisar
      </button>

    </form>

    <?php if (isset($_GET["sucesso"])): ?>
      <div class="login-success">
        Status atualizado com sucesso.
      </div>
    <?php endif; ?>

    <?php if ($agendamentos->num_rows === 0): ?>
      <div class="login-error">
        Nenhum agendamento encontrado.
      </div>
    <?php endif; ?>

    <?php while ($a = $agendamentos->fetch_assoc()): ?>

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
            <?php echo htmlspecialchars($a["cliente"]); ?>
          </p>

          <p>
            Telefone:
            <?php echo htmlspecialchars($a["telefone"]); ?>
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

        <div class="admin-actions">

          <a
            class="mini-action"
            href="agendamentos_admin.php?id=<?php echo $a["id"]; ?>&status=pendente"
          >
            Pendente
          </a>

          <a
            class="mini-action"
            href="agendamentos_admin.php?id=<?php echo $a["id"]; ?>&status=confirmado"
          >
            Confirmar
          </a>

          <a
            class="mini-action success"
            href="agendamentos_admin.php?id=<?php echo $a["id"]; ?>&status=concluido"
          >
            Concluir
          </a>

          <a
            class="mini-action danger"
            href="agendamentos_admin.php?id=<?php echo $a["id"]; ?>&status=cancelado"
            onclick="return confirm('Deseja cancelar este agendamento?')"
          >
            Cancelar
          </a>

          <a
            class="mini-action"
            href="reagendar_admin.php?id=<?php echo $a["id"]; ?>"
          >
            Reagendar
          </a>

        </div>

      </div>

    <?php endwhile; ?>

  </section>
</main>

</body>
</html>