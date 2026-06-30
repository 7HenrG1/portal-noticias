<?php
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';
require_once '../conexao-funcoes/funcoes.php';

// Busca todos os usuários cadastrados no sistema
$stmt = $pdo->query("SELECT id, nome, email, data_cadastro FROM usuarios ORDER BY nome ASC");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Portal de Viagens</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="bg-sky-700 text-white shadow-md py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold tracking-wide">👥 Administração de Usuários</h1>
        <div class="flex items-center gap-4">
            <a href="../area-restrita/dashboard.php" class="hover:underline text-sky-200">Voltar ao Painel</a>
            <a href="../index.php" class="hover:underline text-sky-200">Ver Site</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6 mt-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Usuários Cadastrados</h2>
            <p class="text-sm text-slate-500">Lista de viajantes e autores que fazem parte do portal.</p>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">E-mail</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Membro Desde</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($usuarios as $user): ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500 font-mono">
                                #<?= $user['id'] ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">
                                <?= htmlspecialchars($user['nome']) ?>
                                <?php if ($user['id'] == $_SESSION['usuario_id']): ?>
                                    <span class="ml-2 bg-sky-100 text-sky-800 text-xs px-2 py-0.5 rounded-full font-normal">Você</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <?= htmlspecialchars($user['email']) ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                <?= date('d/m/Y', strtotime($user['data_cadastro'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>