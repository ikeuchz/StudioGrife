<?php
session_start();
date_default_timezone_set("America/Sao_Paulo");

require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "cliente") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

$funcionarios = $conn->query(
    "SELECT id, nome, especialidade
     FROM clientes
     WHERE cargo = 'funcionario'
     ORDER BY nome"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cliente_id = $_SESSION["cliente_id"];
    $funcionario_id = $_POST["funcionario_id"] ?? "";
    $servicosSelecionados = $_POST["servicos"] ?? [];
    $data = $_POST["data_agendamento"] ?? "";
    $horario = $_POST["horario"] ?? "";

    if (empty($funcionario_id) || empty($servicosSelecionados) || empty($data) || empty($horario)) {
        $mensagem = "Preencha todos os campos.";
    } else {

        $cliente = $conn->prepare(
            "SELECT nome, telefone FROM clientes WHERE id = ?"
        );

        $cliente->bind_param("i", $cliente_id);
        $cliente->execute();
        $dadosCliente = $cliente->get_result()->fetch_assoc();

        $ids = implode(",", array_map("intval", $servicosSelecionados));

        $servicosQuery = $conn->query(
            "SELECT id, nome, preco, duracao_minutos
             FROM servicos
             WHERE id IN ($ids)"
        );

        $nomesServicos = [];
        $valorTotal = 0;
        $duracaoTotal = 0;
        $servicosDados = [];

        while ($s = $servicosQuery->fetch_assoc()) {
            $nomesServicos[] = $s["nome"];
            $valorTotal += $s["preco"];
            $duracaoTotal += $s["duracao_minutos"];
            $servicosDados[] = $s;
        }

        $servicoTexto = implode(", ", $nomesServicos);
        $horarioBanco = strlen($horario) === 5 ? $horario . ":00" : $horario;

        $inicioNovo = strtotime($data . " " . $horarioBanco);
        $fimNovo = $inicioNovo + ($duracaoTotal * 60);

        if ($inicioNovo <= time()) {
            $mensagem = "Não é possível agendar um horário que já passou.";
        } else {

            $ocupados = $conn->prepare(
                "SELECT a.id, a.horario, SUM(s.duracao_minutos) AS duracao
                 FROM agendamentos a
                 INNER JOIN agendamento_servicos ags ON ags.agendamento_id = a.id
                 INNER JOIN servicos s ON s.id = ags.servico_id
                 WHERE a.funcionario_id = ?
                 AND a.data_agendamento = ?
                 AND a.status IN ('pendente', 'confirmado')
                 GROUP BY a.id, a.horario"
            );

            $ocupados->bind_param("is", $funcionario_id, $data);
            $ocupados->execute();
            $resultadoOcupados = $ocupados->get_result();

            $temConflito = false;

            while ($o = $resultadoOcupados->fetch_assoc()) {
                $inicioExistente = strtotime($data . " " . $o["horario"]);
                $fimExistente = $inicioExistente + ((int)$o["duracao"] * 60);

                if ($inicioNovo < $fimExistente && $fimNovo > $inicioExistente) {
                    $temConflito = true;
                    break;
                }
            }

            if ($temConflito) {
                $mensagem = "Esse horário entra em conflito com outro agendamento.";
            } else {

                $sql = $conn->prepare(
                    "INSERT INTO agendamentos
                    (
                        cliente_id,
                        funcionario_id,
                        nome,
                        telefone,
                        servico,
                        valor_total,
                        data_agendamento,
                        horario,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendente')"
                );

                $sql->bind_param(
                    "iisssdss",
                    $cliente_id,
                    $funcionario_id,
                    $dadosCliente["nome"],
                    $dadosCliente["telefone"],
                    $servicoTexto,
                    $valorTotal,
                    $data,
                    $horarioBanco
                );

                if ($sql->execute()) {

                    $agendamento_id = $conn->insert_id;

                    $insertServico = $conn->prepare(
                        "INSERT INTO agendamento_servicos
                        (agendamento_id, servico_id, preco_unitario)
                        VALUES (?, ?, ?)"
                    );

                    foreach ($servicosDados as $servicoItem) {
                        $insertServico->bind_param(
                            "iid",
                            $agendamento_id,
                            $servicoItem["id"],
                            $servicoItem["preco"]
                        );

                        $insertServico->execute();
                    }

                    $mensagem = "Horário solicitado com sucesso! Valor total: R$ " . number_format($valorTotal, 2, ",", ".");

                } else {
                    $mensagem = "Erro ao agendar horário.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Agendar horário | Studio Grife</title>

  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">

  <section class="login-card">

    <p class="eyebrow">AGENDAMENTO</p>

    <h1>Agendar horário</h1>

    <p class="login-text">
      Escolha o profissional, um ou mais serviços, data e horário disponível.
    </p>

    <?php if (!empty($mensagem)): ?>
      <div class="<?php echo str_contains($mensagem, 'sucesso') ? 'login-success' : 'login-error'; ?>">
        <?php echo htmlspecialchars($mensagem); ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="login-form">

      <div class="form-group">
        <label for="funcionario_id">Profissional</label>

        <select name="funcionario_id" id="funcionario_id" required>
          <option value="">Selecione um profissional</option>

          <?php while ($f = $funcionarios->fetch_assoc()): ?>
            <option value="<?php echo $f["id"]; ?>">
              <?php echo htmlspecialchars($f["nome"]); ?>

              <?php if (!empty($f["especialidade"])): ?>
                - <?php echo htmlspecialchars($f["especialidade"]); ?>
              <?php endif; ?>
            </option>
          <?php endwhile; ?>

        </select>
      </div>

      <div class="form-group">
        <label>Serviços</label>

        <div id="servicos" class="dias-checkbox">
          <label>Escolha um profissional primeiro</label>
        </div>
      </div>

      <div class="form-group">
        <label>Resumo</label>
        <div class="login-success" id="resumoServicos" style="display:none;"></div>
      </div>

      <div class="form-group">
        <label for="data_agendamento">Data disponível</label>

        <select name="data_agendamento" id="data_agendamento" required>
          <option value="">Escolha um profissional primeiro</option>
        </select>
      </div>

      <div class="form-group">
        <label for="horario">Horário disponível</label>

        <select name="horario" id="horario" required>
          <option value="">Escolha uma data primeiro</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">
        Confirmar agendamento
      </button>

    </form>

  </section>

</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const funcionario = document.getElementById("funcionario_id");
  const servicos = document.getElementById("servicos");
  const data = document.getElementById("data_agendamento");
  const horario = document.getElementById("horario");
  const resumo = document.getElementById("resumoServicos");

  function resetServicos() {
    servicos.innerHTML = "<label>Escolha um profissional primeiro</label>";
    resumo.style.display = "none";
    resumo.innerHTML = "";
  }

  function resetDatas() {
    data.innerHTML = '<option value="">Escolha um profissional primeiro</option>';
  }

  function resetHorarios() {
    horario.innerHTML = '<option value="">Escolha uma data primeiro</option>';
  }

  function atualizarResumo() {
    const marcados = document.querySelectorAll('input[name="servicos[]"]:checked');

    let total = 0;
    let duracao = 0;

    marcados.forEach((item) => {
      total += Number(item.dataset.preco);
      duracao += Number(item.dataset.duracao);
    });

    if (marcados.length === 0) {
      resumo.style.display = "none";
      resumo.innerHTML = "";
      horario.innerHTML = '<option value="">Escolha serviço e data primeiro</option>';
      return;
    }

    resumo.style.display = "block";
    resumo.innerHTML =
      "Serviços selecionados: " + marcados.length +
      "<br>Valor total: R$ " + total.toFixed(2).replace(".", ",") +
      "<br>Duração estimada: " + duracao + " minutos";

    if (data.value) {
      carregarHorarios();
    }
  }

  function carregarServicos() {
    const funcionarioId = funcionario.value;

    resetDatas();
    resetHorarios();
    resumo.style.display = "none";

    if (!funcionarioId) {
      resetServicos();
      return;
    }

    servicos.innerHTML = "<label>Carregando serviços...</label>";

    fetch(
      "backend/buscar_servicos_funcionario.php?funcionario_id=" +
      encodeURIComponent(funcionarioId)
    )
      .then(response => response.json())
      .then(lista => {
        servicos.innerHTML = "";

        if (!lista || lista.length === 0) {
          servicos.innerHTML = "<label>Nenhum serviço vinculado</label>";
          return;
        }

        lista.forEach(item => {
          const label = document.createElement("label");

          label.innerHTML = `
            <input
              type="checkbox"
              name="servicos[]"
              value="${item.id}"
              data-preco="${item.preco_numero}"
              data-duracao="${item.duracao}"
            >

            <div>
              <strong>${item.nome}</strong>
              <small>R$ ${item.preco} · ${item.duracao} min</small>
            </div>
          `;

          servicos.appendChild(label);
        });

        document.querySelectorAll('input[name="servicos[]"]').forEach((checkbox) => {
          checkbox.addEventListener("change", atualizarResumo);
        });
      })
      .catch(() => {
        servicos.innerHTML = "<label>Erro ao carregar serviços</label>";
      });
  }

  function carregarDatas() {
    const funcionarioId = funcionario.value;

    resetHorarios();

    if (!funcionarioId) {
      resetDatas();
      return;
    }

    data.innerHTML = '<option value="">Carregando datas...</option>';

    fetch(
      "backend/buscar_datas.php?funcionario_id=" +
      encodeURIComponent(funcionarioId)
    )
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
    const marcados = document.querySelectorAll('input[name="servicos[]"]:checked');

    if (!funcionarioId || !dataSelecionada || marcados.length === 0) {
      horario.innerHTML = '<option value="">Escolha serviço e data primeiro</option>';
      return;
    }

    let duracaoTotal = 0;

    marcados.forEach((item) => {
      duracaoTotal += Number(item.dataset.duracao);
    });

    horario.innerHTML = '<option value="">Carregando horários...</option>';

    fetch(
      "backend/buscar_horarios.php?funcionario_id=" +
      encodeURIComponent(funcionarioId) +
      "&data=" +
      encodeURIComponent(dataSelecionada) +
      "&duracao=" +
      encodeURIComponent(duracaoTotal)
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

  funcionario.addEventListener("change", () => {
    carregarServicos();
    carregarDatas();
  });

  data.addEventListener("change", carregarHorarios);
});
</script>

</body>
</html>