<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $funcionario_id = $_POST["funcionario_id"] ?? "";
    $servicos = $_POST["servicos"] ?? [];

    if (!empty($funcionario_id)) {
        $delete = $conn->prepare(
            "DELETE FROM funcionario_servicos WHERE funcionario_id = ?"
        );
        $delete->bind_param("i", $funcionario_id);
        $delete->execute();

        if (!empty($servicos)) {
            $insert = $conn->prepare(
                "INSERT INTO funcionario_servicos
                (funcionario_id, servico_id)
                VALUES (?, ?)"
            );

            foreach ($servicos as $servico_id) {
                $insert->bind_param("ii", $funcionario_id, $servico_id);
                $insert->execute();
            }
        }

        header("Location: funcionario_servicos.php?sucesso=1");
        exit;
    }
}

$funcionarios = $conn->query(
    "SELECT id, nome FROM clientes
     WHERE cargo = 'funcionario'
     ORDER BY nome"
);

$servicos = $conn->query(
    "SELECT id, nome FROM servicos
     WHERE ativo = 1
     ORDER BY nome"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Serviços dos Funcionários | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>
    <h1>Serviços dos funcionários</h1>

    <?php if (isset($_GET["sucesso"])): ?>
      <div class="login-success">
        Serviços atualizados com sucesso.
      </div>
    <?php endif; ?>

    <form method="POST" class="login-form">

      <div class="form-group">
        <label>Funcionário</label>

        <select name="funcionario_id" required>
          <option value="">Selecione um funcionário</option>

          <?php while ($f = $funcionarios->fetch_assoc()): ?>
            <option value="<?php echo $f["id"]; ?>">
              <?php echo htmlspecialchars($f["nome"]); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Serviços que ele realiza</label>

        <div class="dias-checkbox">
          <?php while ($s = $servicos->fetch_assoc()): ?>
            <label>
              <input
                type="checkbox"
                name="servicos[]"
                value="<?php echo $s["id"]; ?>"
              >
              <?php echo htmlspecialchars($s["nome"]); ?>
            </label>
          <?php endwhile; ?>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        Salvar serviços
      </button>

    </form>

  </section>
</main>

</body>
</html>