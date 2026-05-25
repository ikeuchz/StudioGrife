<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    if (!empty($email)) {

        $sql = $conn->prepare(
            "SELECT id, nome FROM clientes WHERE email = ?"
        );

        $sql->bind_param("s", $email);
        $sql->execute();

        $resultado = $sql->get_result();

        if ($resultado->num_rows > 0) {

            $cliente = $resultado->fetch_assoc();

            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);
            $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $update = $conn->prepare(
                "UPDATE clientes
                 SET reset_token = ?, reset_expira = ?
                 WHERE id = ?"
            );

            $update->bind_param("ssi", $tokenHash, $expira, $cliente["id"]);
            $update->execute();

            $link = "http://localhost/studio-grife-final/redefinir_senha.php?token=" . $token;

            $assunto = "Redefinicao de senha - Studio Grife";

            $mensagem =
"Olá, " . $cliente["nome"] . ".

Recebemos uma solicitação para redefinir sua senha.

Clique no link abaixo para criar uma nova senha:

" . $link . "

Este link expira em 1 hora.

Se você não solicitou essa alteração, ignore este email.";

            $headers = "From: Studio Grife <studiogrife677@gmail.com>\r\n";
            $headers .= "Reply-To: studiogrife677@gmail.com\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            mail($email, $assunto, $mensagem, $headers);
        }
    }

    header("Location: ../esqueci_senha.php?enviado=1");
    exit;
}

header("Location: ../login.php");
exit;
?>