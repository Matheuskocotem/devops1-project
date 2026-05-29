<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — <?= htmlspecialchars($pageTitle ?? 'Gerenciamento de Tarefas') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header class="site-header">
    <a href="/" class="logo">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 44" fill="none" aria-hidden="true">
            <rect x="0" y="2" width="40" height="40" rx="9" fill="#4F46E5"/>
            <path d="M9 22 L18 31 L31 13" stroke="white" stroke-width="3.5"
                  stroke-linecap="round" stroke-linejoin="round"/>
            <text x="50" y="31" font-family="Arial,Helvetica,sans-serif"
                  font-size="24" font-weight="700" fill="#4F46E5">Task</text>
            <text x="107" y="31" font-family="Arial,Helvetica,sans-serif"
                  font-size="24" font-weight="700" fill="#1E293B">Flow</text>
        </svg>
        <span class="sr-only">TaskFlow</span>
    </a>
    <nav class="site-nav">
        <a href="/" class="nav-link">Tarefas</a>
        <a href="/create.php" class="btn btn-primary">+ Nova Tarefa</a>
    </nav>
</header>

<main class="container">
    <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? '') ?></h1>
