<?php
declare(strict_types=1);

require_once __DIR__ . '/conn.php';

/* Só POST. GET nesta URL não deve fazer nada. */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../cadastro.html', true, 303);
    exit;
}

/* Honeypot: robô preenche, humano não. Fingimos sucesso e não gravamos nada. */
if (trim((string) ($_POST['site'] ?? '')) !== '') {
    header('Location: ../obrigado.html', true, 303);
    exit;
}

/* ------------------------------------------------------------------ validar
   A validação do HTML é conveniência para o usuário. Esta aqui é a que vale:
   qualquer um pode mandar um POST direto, sem passar pelo formulário. */
$erros = [];

$nome = trim((string) ($_POST['nome'] ?? ''));
if (mb_strlen($nome) < 3 || mb_strlen($nome) > 120) {
    $erros[] = 'O nome precisa ter entre 3 e 120 caracteres.';
}

$email = trim((string) ($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    $erros[] = 'Informe um e-mail válido.';
}

$ddd = preg_replace('/\D/', '', (string) ($_POST['ddd'] ?? ''));
if (!preg_match('/^[1-9][1-9]$/', $ddd)) {
    $erros[] = 'O DDD precisa ter dois dígitos, de 11 a 99.';
}

/* Guardamos só os dígitos. Formatação é problema da camada de exibição. */
$celular = preg_replace('/\D/', '', (string) ($_POST['celular'] ?? ''));
if (!preg_match('/^9?[0-9]{8}$/', $celular)) {
    $erros[] = 'O celular precisa ter 8 ou 9 dígitos, sem o DDD.';
}

$ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA',
        'PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
$estado = strtoupper(trim((string) ($_POST['estado'] ?? '')));
if (!in_array($estado, $ufs, true)) {
    $erros[] = 'Selecione um estado válido.';
}

$cidade = trim((string) ($_POST['cidade'] ?? ''));
if ($cidade === '' || mb_strlen($cidade) > 80) {
    $erros[] = 'Informe a cidade.';
}

$plataformas = ['PS5', 'PS4', 'PC', 'NENHUMA'];
$plataforma = strtoupper(trim((string) ($_POST['plataforma'] ?? '')));
if (!in_array($plataforma, $plataformas, true)) {
    $erros[] = 'Selecione onde você joga.';
}

/* ------------------------------------------------------------------ gravar */
if (!$erros) {
    try {
        $pdo = conectar();
        $sql = 'INSERT INTO usuarios (nome, email, ddd, celular, estado, cidade, plataforma)
                VALUES (:nome, :email, :ddd, :celular, :estado, :cidade, :plataforma)';
        $pdo->prepare($sql)->execute([
            ':nome'       => $nome,
            ':email'      => $email,
            ':ddd'        => $ddd,
            ':celular'    => $celular,
            ':estado'     => $estado,
            ':cidade'     => $cidade,
            ':plataforma' => $plataforma,
        ]);

        /* Post/Redirect/Get: sem isso, dar F5 na página duplica o cadastro. */
        header('Location: ../obrigado.html', true, 303);
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {           // viola a chave única
            $erros[] = 'Este e-mail já está cadastrado.';
        } else {
            error_log('[cadastro] ' . $e->getMessage()); // log para o dev
            $erros[] = 'Não conseguimos salvar agora. Tente de novo em alguns minutos.';
        }
    } catch (Throwable $e) {
        error_log('[cadastro] ' . $e->getMessage());
        $erros[] = 'Não conseguimos salvar agora. Tente de novo em alguns minutos.';
    }
}

/* ---------------------------------------------------------------- devolver */
http_response_code(422);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro não enviado — Ragnarök</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Karla:wght@400;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/base.css">
  <link rel="stylesheet" href="../assets/css/paginas.css">
</head>
<body>
  <main class="container" style="padding-block:5rem">
    <p class="sobrancelha">Nada foi gravado</p>
    <h1>Cadastro não enviado</h1>
    <div class="painel prosa">
      <ul>
        <?php foreach ($erros as $erro): ?>
          <!-- htmlspecialchars: nada que veio do usuário volta para a página como HTML -->
          <li><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
      <p><a class="botao botao--fantasma" href="../cadastro.html">Voltar e corrigir</a></p>
    </div>
  </main>
</body>
</html>
