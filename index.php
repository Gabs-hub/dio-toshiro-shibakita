<?php
ini_set("display_errors", 1);
header('Content-Type: text/html; charset=utf-8');

// Credenciais via variáveis de ambiente (sem hardcode!)
$servername = getenv('DB_HOST') ?: 'db';
$username   = getenv('DB_USER') ?: 'appuser';
$password   = getenv('DB_PASS') ?: '';
$database   = getenv('DB_NAME') ?: 'meubanco';

$link = new mysqli($servername, $username, $password, $database);

if (mysqli_connect_errno()) {
    http_response_code(500);
    echo "<p style='color:red;'>Erro de conexão: " . htmlspecialchars(mysqli_connect_error()) . "</p>";
    exit();
}

$valor_rand1 = rand(1, 999);
$valor_rand2 = strtoupper(substr(bin2hex(random_bytes(4)), 1));
$host_name   = gethostname();

// Usa prepared statement para evitar SQL Injection
$stmt = $link->prepare(
    "INSERT INTO dados (AlunoID, Nome, Sobrenome, Endereco, Cidade, Host) VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("isssss", $valor_rand1, $valor_rand2, $valor_rand2, $valor_rand2, $valor_rand2, $host_name);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Microsserviços com Docker</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9; }
        .success { color: green; font-weight: bold; }
        .error   { color: red; font-weight: bold; }
        code { background: #eee; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🐳 Microsserviços com Docker</h2>
        <p><strong>PHP Version:</strong> <?= phpversion() ?></p>
        <p><strong>Container (Host):</strong> <code><?= htmlspecialchars($host_name) ?></code></p>
        <hr>
        <?php if ($stmt->execute()): ?>
            <p class="success">✅ Registro inserido com sucesso!</p>
            <p><strong>AlunoID:</strong> <?= $valor_rand1 ?> | <strong>Dados:</strong> <?= $valor_rand2 ?></p>
        <?php else: ?>
            <p class="error">❌ Erro: <?= htmlspecialchars($stmt->error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$stmt->close();
$link->close();
?>
