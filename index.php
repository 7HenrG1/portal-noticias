<?php
require_once './conexao-funcoes/conexao.php';
session_start();

// Busca todas as notícias associando o nome do autor usando JOIN
$sql = "SELECT noticias.*, usuarios.nome AS autor_nome 
        FROM noticias 
        JOIN usuarios ON noticias.autor = usuarios.id 
        ORDER BY noticias.data DESC";
$stmt = $pdo->query($sql);
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaje Mais - Portal de Notícias de Turismo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-sky-600 tracking-wide flex items-center gap-2">
                ✈️ Viaje Mais!
            </a>
            <nav class="flex items-center gap-6 font-medium">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="area-restrita/dashboard.php" class="text-sky-600 hover:text-sky-700">Meu Painel</a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-md text-sm transition-colors">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="text-slate-600 hover:text-sky-600 transition-colors">Entrar</a>
                    <a href="cadastro.php" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-1.5 rounded-md text-sm transition-colors">Criar Conta</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-r from-sky-500 to-teal-500 text-white py-16 px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Descubra o Seu Próximo Destino</h1>
        <p class="text-lg md:text-xl text-sky-50 max-w-2xl mx-auto">Dicas, roteiros e histórias de viagens escritas por viajantes reais do mundo inteiro.</p>
    </section>

    <main class="max-w-6xl mx-auto px-6 py-12">
        <h2 class="text-2xl font-bold border-b-2 border-sky-500 pb-2 mb-8 inline-block">Últimas Publicações</h2>
        
        <?php if (empty($noticias)): ?>
            <div class="bg-white p-12 rounded-xl text-center shadow border text-slate-500">
                <p class="text-lg font-medium">Ainda não há nenhum roteiro de viagem publicado.</p>
                <?php if (!isset($_SESSION['usuario_id'])): ?>
                    <p class="text-sm mt-2"><a href="./login.php" class="text-sky-600 hover:underline">Faça login</a> para publicar a primeira notícia!</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($noticias as $item): ?>
                    <article class="bg-white rounded-xl shadow-md overflow-hidden border border-slate-100 flex flex-col hover:shadow-lg transition-shadow">
                        <div class="h-48 overflow-hidden bg-slate-200">
                            <?php if ($item['imagem']): ?>
                                <img src="<?= htmlspecialchars($item['imagem']) ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" alt="Imagem do destino">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 font-medium">📷 Sem imagem</div>
                            <?php endif; ?>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 line-clamp-2 hover:text-sky-600 mb-2">
                                    <a href="noticia.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['titulo']) ?></a>
                                </h3>
                                <p class="text-slate-600 text-sm line-clamp-3 mb-4">
                                    <?= htmlspecialchars(mb_strimwidth($item['noticia'], 0, 140, '...')) ?>
                                </p>
                            </div>
                            
                            <div class="border-t border-slate-100 pt-4 text-xs text-slate-500 flex justify-between items-center">
                                <span>Por: <strong class="text-slate-700"><?= htmlspecialchars($item['autor_nome']) ?></strong></span>
                                <span><?= date('d/m/Y', strtotime($item['data'])) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-slate-800 text-slate-400 py-6 text-center text-sm border-t border-slate-700 mt-12">
        <p>&copy; <?= date('Y') ?> Viaje Mais - Portal Académico de Turismo. Todos os direitos reservados.</p>
    </footer>

</body>
</html>