<?php
declare(strict_types=1);

/**
 * Conexão PDO. Retorna o objeto em vez de deixar uma variável global solta.
 *
 * Diferenças em relação ao mysqli do projeto original:
 *  - credenciais fora do código, em config.php (fora do versionamento);
 *  - erros viram exceções (ERRMODE_EXCEPTION), não avisos silenciosos;
 *  - emulação de prepared statements desligada: o banco prepara de verdade;
 *  - a mensagem de erro nunca vaza para o navegador.
 */
function conectar(): PDO
{
    $caminho = __DIR__ . '/config.php';
    if (!is_file($caminho)) {
        throw new RuntimeException('config.php nao encontrado. Copie config.example.php.');
    }

    $cfg = require $caminho;

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $cfg['host'], $cfg['porta'], $cfg['banco']
    );

    return new PDO($dsn, $cfg['user'], $cfg['senha'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}
