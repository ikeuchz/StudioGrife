<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["token"] ?? "";
    $senha = trim($_POST["senha"] ?? "");

    if (empty($token) || empty($senha)) {
        header("Location: ../login.php?erro=1");
        exit;
    }

    $sql = $conn->prepare(
        "SELECT id FROM clientes
         WHERE reset_token = ?
         AND reset_expira > NOW()"
    );

    $sql->bind_param("s", $token);
    $sql->execute();

    $resultado = $sql->get_result();

    if ($resultado->num_rows === 0) {
        header("Location: ../redefinir_senha.php?erro=1&token=" . urlencode($token));
        exit;
    }

    $cliente = $resultado->fetch_assoc();

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $update = $conn->prepare(
        "UPDATE clientes
         SET senha = ?, reset_token = NULL, reset_expira = NULL
         WHERE id = ?"
    );

    $update->bind_param("si", $senhaHash, $cliente["id"]);
    $update->execute();

    header("Location: ../login.php?senha=alterada");
    exit;
}
?>