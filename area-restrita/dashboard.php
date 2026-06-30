<?php
// 1. Força a inicialização da sessão antes de qualquer saída de texto ou HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Ativa a exibição de erros do PHP para você ver exatamente o que está quebrando
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 3. Inclui os arquivos necessários
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';

// 4. Se a conexão veio com outro nome (ex: $conn), alinhamos para $pdo
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

// 5. Verifica se o usuário realmente tem um ID de sessão ativo
$autor_id = $_SESSION['usuario_id'] ?? null;

if (!$autor_id) {
    die("Erro: Usuário não está logado ou a sessão foi perdida. Verifique o arquivo 'verifica_login.php'.");
}

$minhas_noticias = [];

// 6. Bloco try-catch para capturar erros específicos do Banco de Dados (SQL)
try {
    $stmt = $pdo->prepare("SELECT * FROM noticias WHERE autor = ? ORDER BY data DESC");
    $stmt->execute([$autor_id]);
    $minhas_noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro no Banco de Dados: " . $e->getMessage() . "<br>Verifique se os nomes das colunas (autor, data) estão corretos.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Meu Painel de Viagens</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-sky-700 text-white shadow-md py-4 px-6 flex justify-between items-center">
        <h1 class="text-xl font-bold tracking-wide">✈️ Portal de Turismo</h1>
        <div class="flex items-center gap-4">
            <span>Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Viajante') ?></strong>!</span>
            <a href="../index.php" class="hover:underline text-sky-200">Ver Site</a>
            <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">Sair</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 mt-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Minhas Publicações de Viagem</h2>
            <a href="nova_noticia.php" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-md font-medium transition-colors">+ Nova Notícia</a>
        </div>

        <?php if (empty($minhas_noticias)): ?>
            <div class="bg-white p-8 rounded-lg shadow border text-center text-slate-500">
                Você ainda não publicou nenhum roteiro ou notícia de viagem. Que tal criar a sua primeira?
            </div>
        <?php else: ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Imagem</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Título</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Data</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($minhas_noticias as $item): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if (!empty($item['imagem'])): ?>
                                        <img src="<?= htmlspecialchars($item['imagem']) ?>" class="w-16 h-10 object-cover rounded shadow-sm">
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">Sem foto</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                    <?= htmlspecialchars($item['titulo'] ?? 'Sem título') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    <?= isset($item['data']) ? date('d/m/Y', strtotime($item['data'])) : '--/--/----' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="editar_noticia.php?id=<?= $item['id'] ?? '' ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                                    <a href="excluir_noticia.php?id=<?= $item['id'] ?? '' ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Tem certeza que deseja excluir essa notícia?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>