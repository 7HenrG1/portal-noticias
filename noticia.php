<?php
require_once './conexao-funcoes/conexao.php';
session_start();

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location:index.php');
    exit();
}

// Busca a notícia específica e traz o nome do autor também
$sql = "SELECT noticias.*, usuarios.nome AS autor_nome 
        FROM noticias 
        JOIN usuarios ON noticias.autor = usuarios.id 
        WHERE noticias.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    die("A notícia/roteiro solicitado não existe no nosso portal!");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?> - Viaje Mais</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <header class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl font-bold text-sky-600 tracking-wide">✈️ Viaje Mais</a>
            <a href="index.php" class="text-sm font-medium text-slate-500 hover:text-sky-600">← Voltar para a Home</a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 flex-1 w-full">
        <article class="bg-white rounded-xl shadow-md overflow-hidden p-6 md:p-8">
            
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4 leading-tight">
                <?= htmlspecialchars($noticia['titulo']) ?>
            </h1>

            <div class="flex items-center gap-4 text-sm text-slate-500 mb-6 border-b border-slate-100 pb-4">
                <div>Publicado por <strong class="text-slate-700"><?= htmlspecialchars($noticia['autor_nome']) ?></strong></div>
                <div class="text-slate-300">|</div>
                <div>Em <?= date('d/m/Y \à\s H:i', strtotime($noticia['data'])) ?></div>
            </div>

            <?php if ($noticia['imagem']): ?>
                <div class="mb-6 rounded-lg overflow-hidden max-h-[450px] shadow-sm">
                    <img src="<?= htmlspecialchars($noticia['imagem']) ?>" class="w-full h-full object-cover" alt="Capa da notícia">
                </div>
            <?php endif; ?>

            <div class="text-slate-700 text-base md:text-lg leading-relaxed whitespace-pre-line">
                <?= htmlspecialchars($noticia['noticia']) ?>
            </div>

        </article>
    </main>

    <footer class="bg-slate-800 text-slate-400 py-6 text-center text-sm border-t border-slate-700 mt-12">
        <p>&copy; <?= date('Y') ?> Viaje Mais - Portal Académico de Turismo. Todos os direitos reservados.</p>
    </footer>

</body>
</html>