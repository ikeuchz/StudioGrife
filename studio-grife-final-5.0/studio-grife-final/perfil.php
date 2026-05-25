<?php
session_start();

if (!isset($_SESSION["cliente_id"])) {
    header("Location: login.php?precisa_login=1");
    exit;
}

$nome = $_SESSION["cliente_nome"] ?? "";
$email = $_SESSION["cliente_email"] ?? "";
$telefone = $_SESSION["cliente_telefone"] ?? "";
$foto = $_SESSION["cliente_foto"] ?? "";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Meu Perfil | Studio Grife</title>

  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

  <?php include "includes/header.php"; ?>

  <main class="login-page">

    <section class="login-card">

      <p class="eyebrow">PERFIL</p>

      <h1>Minha conta</h1>

      <?php if (isset($_GET["sucesso"])): ?>
        <div class="login-success">
          Perfil atualizado com sucesso.
        </div>
      <?php endif; ?>

      <?php if (isset($_GET["erro"])): ?>
        <div class="login-error">
          Não foi possível atualizar o perfil.
        </div>
      <?php endif; ?>

      <div class="perfil-preview">

        <?php if (!empty($foto)): ?>
          <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto de perfil">
        <?php else: ?>
          <div class="perfil-letra">
            <?php echo strtoupper(substr($nome, 0, 1)); ?>
          </div>
        <?php endif; ?>

        <div>
          <strong><?php echo htmlspecialchars($nome); ?></strong>
          <p><?php echo htmlspecialchars($email); ?></p>
        </div>

      </div>

      <form
        action="backend/atualizar_perfil.php"
        method="POST"
        enctype="multipart/form-data"
        class="login-form"
      >

        <div class="form-group">
          <label for="nome">Nome completo</label>
          <input
            type="text"
            id="nome"
            name="nome"
            value="<?php echo htmlspecialchars($nome); ?>"
            required
          />
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
          />
        </div>

        <div class="form-group">
          <label for="telefone">Telefone</label>
          <input
            type="text"
            id="telefone"
            name="telefone"
            value="<?php echo htmlspecialchars($telefone); ?>"
            required
          />
        </div>

        <div class="form-group">
          <label for="senha">Nova senha</label>
          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Deixe em branco para manter a senha atual"
          />
        </div>

        <div class="form-group">
          <label for="foto">Foto de perfil</label>
          <input
            type="file"
            id="foto"
            name="foto"
            accept="image/*"
          />
        </div>

        <button type="submit" class="btn-submit">
          Salvar alterações
        </button>

      </form>

      <p class="login-footer">
        <a href="backend/logout.php">
          Sair da conta
        </a>
      </p>

    </section>

  </main>

</body>
</html>