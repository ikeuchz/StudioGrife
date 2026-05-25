<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Login | Studio Grife</title>

  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

  <?php include "includes/header.php"; ?>

  <main class="login-page">

    <section class="login-card">

      <p class="eyebrow">
        LOGIN
      </p>

      <h1>
        Entrar na conta
      </h1>

      <p class="login-text">
        Acesse sua conta para conseguir agendar horários no Studio Grife.
      </p>

      <?php if (isset($_GET["erro"])): ?>
        <div class="login-error">
          Usuário ou senha incorretos.
        </div>
      <?php endif; ?>

      <?php if (isset($_GET["cadastro"])): ?>
        <div class="login-success">
          Cadastro realizado com sucesso. Faça login para continuar.
        </div>
      <?php endif; ?>

      <?php if (isset($_GET["precisa_login"])): ?>
        <div class="login-error">
          Você precisa estar logado para agendar um horário.
        </div>
      <?php endif; ?>

      <form action="backend/login_cliente.php" method="POST" class="login-form">

        <div class="form-group">
          <label for="login">Email ou telefone</label>

          <input
            type="text"
            id="login"
            name="login"
            placeholder="Digite seu email ou telefone"
            required
          />
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>

          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Digite sua senha"
            required
          />
        </div>

        <button type="submit" class="btn-submit">
          Entrar
        </button>

        <p class="login-footer">
</p>

      </form>

      <p class="login-footer">
        Ainda não possui cadastro?
        <a href="cadastro.html">
          Criar conta 
        </a>
      </p>

    </section>

  </main>

</body>
</html>