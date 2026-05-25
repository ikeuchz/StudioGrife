<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $telefone = trim($_POST["telefone"]);
    $senha = trim($_POST["senha"]);

    if (empty($nome) || empty($email) || empty($telefone) || empty($senha)) {
        die("Preencha todos os campos.");
    }

    $verificar = $conn->prepare(
        "SELECT id FROM clientes
         WHERE email = ? OR telefone = ?"
    );

    $verificar->bind_param("ss", $email, $telefone);
    $verificar->execute();

    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {
        die("Este email ou telefone já está cadastrado.");
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = $conn->prepare(
        "INSERT INTO clientes
        (nome, telefone, email, senha)
        VALUES (?, ?, ?, ?)"
    );

    $sql->bind_param("ssss", $nome, $telefone, $email, $senhaHash);

    if ($sql->execute()) {
        header("Location: ../login.php?cadastro=sucesso");
        exit;
    } else {
        echo "Erro ao cadastrar cliente.";
    }

    $sql->close();
    $conn->close();
}
?>