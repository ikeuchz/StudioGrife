<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $acao = $_POST["acao"] ?? "";

    if ($acao === "registrar_usuario") {

        $email = trim($_POST["email"] ?? "");
        $cargo = $_POST["cargo"] ?? "funcionario";

        if (empty($email)) {
            $mensagem = "Informe o e-mail do usuário.";
        } else {

            $buscar = $conn->prepare(
                "SELECT id
                 FROM clientes
                 WHERE email = ?"
            );

            $buscar->bind_param("s", $email);
            $buscar->execute();

            $resultado = $buscar->get_result();

            if ($resultado->num_rows === 0) {

                $mensagem = "Nenhum usuário encontrado com esse e-mail.";

            } else {

                $usuario = $resultado->fetch_assoc();
                $id = $usuario["id"];

                $sql = $conn->prepare(
                    "UPDATE clientes
                     SET cargo = ?
                     WHERE id = ?"
                );

                $sql->bind_param("si", $cargo, $id);
                $sql->execute();

                header("Location: funcionarios.php?registrado=1");
                exit;
            }
        }
    }

    if ($acao === "editar_usuario") {

        $id = $_POST["id"] ?? "";
        $cargo = $_POST["cargo"] ?? "cliente";
        $especialidade = trim($_POST["especialidade"] ?? "");

        if (!empty($id)) {
            $sql = $conn->prepare(
                "UPDATE clientes
                 SET cargo = ?, especialidade = ?
                 WHERE id = ?"
            );

            $sql->bind_param("ssi", $cargo, $especialidade, $id);
            $sql->execute();

            header("Location: funcionarios.php?sucesso=1");
            exit;
        }
    }
}

$usuarios = $conn->query(
    "SELECT id, nome, email, telefone, cargo, especialidade
     FROM clientes
     WHERE cargo IN ('funcionario', 'admin')
     ORDER BY 
        FIELD(cargo, 'admin', 'funcionario'),
        nome"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Funcionários | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">PERMISSÕES</p>

    <h1>Funcionários</h1>

    <p class="login-text">
      Registre usuários como funcionários ou administradores e defina suas especialidades.
    </p>

    <?php if (isset($_GET["registrado"])): ?>
      <div class="login-success">
        Usuário registrado com sucesso.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET["sucesso"])): ?>
      <div class="login-success">
        Dados atualizados com sucesso.
      </div>
    <?php endif; ?>

    <?php if (!empty($mensagem)): ?>
      <div class="login-error">
        <?php echo htmlspecialchars($mensagem); ?>
      </div>
    <?php endif; ?>

    <h2>Registrar usuário</h2>

    <form method="POST" class="login-form">

      <input
        type="hidden"
        name="acao"
        value="registrar_usuario"
      >

      <div class="form-group">
        <label for="email">E-mail do usuário cadastrado</label>

        <input
          type="email"
          name="email"
          id="email"
          placeholder="exemplo@email.com"
          required
        >
      </div>

      <div class="form-group">
        <label for="cargo_registro">Cargo</label>

        <select name="cargo" id="cargo_registro" required>
          <option value="funcionario">Funcionário</option>
          <option value="admin">Administrador</option>
          <option value="cliente">Cliente</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">
        Salvar alteração
      </button>

    </form>

    <h2>Funcionários e administradores cadastrados</h2>

    <?php if ($usuarios->num_rows === 0): ?>
      <div class="login-error">
        Nenhum funcionário ou administrador cadastrado.
      </div>
    <?php endif; ?>

    <?php while ($cliente = $usuarios->fetch_assoc()): ?>

      <form method="POST" class="perfil-preview">

        <div>
          <strong>
            <?php echo htmlspecialchars($cliente["nome"]); ?>
          </strong>

          <p>
            Email:
            <?php echo htmlspecialchars($cliente["email"]); ?>
          </p>

          <p>
            Telefone:
            <?php echo htmlspecialchars($cliente["telefone"]); ?>
          </p>

          <p>
            Cargo atual:
            <span class="status-badge status-confirmado">
              <?php echo htmlspecialchars($cliente["cargo"]); ?>
            </span>
          </p>
        </div>

        <div class="admin-actions">

          <input
            type="hidden"
            name="acao"
            value="editar_usuario"
          >

          <input
            type="hidden"
            name="id"
            value="<?php echo $cliente["id"]; ?>"
          >

          <select name="cargo" required>
            <option value="cliente" <?php if ($cliente["cargo"] === "cliente") echo "selected"; ?>>
              Cliente
            </option>

            <option value="funcionario" <?php if ($cliente["cargo"] === "funcionario") echo "selected"; ?>>
              Funcionário
            </option>

            <option value="admin" <?php if ($cliente["cargo"] === "admin") echo "selected"; ?>>
              Administrador
            </option>
          </select>

          <input
            type="text"
            name="especialidade"
            placeholder="Especialidade"
            value="<?php echo htmlspecialchars($cliente["especialidade"] ?? ""); ?>"
          >

          <button type="submit" class="mini-action success">
            Salvar
          </button>

        </div>

      </form>

    <?php endwhile; ?>

  </section>
</main>

</body>
</html>