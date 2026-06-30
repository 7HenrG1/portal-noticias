<?php
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';

$id = $_GET['id'] ?? null;
$autor_id = $_SESSION['usuario_id'];

if (!$id) {
    header('Location:dashboard.php');
    exit();
}

// Busca a notícia garantindo que ela é do autor logado
$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ? AND autor = ?");
$stmt->execute([$id, $autor_id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    die("Notícia não encontrada ou você não tem permissão para editá-la!");
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['noticia']);
    $caminho_imagem = $noticia['imagem']; // Mantém a foto antiga por padrão

    if (!empty($titulo) && !empty($conteudo)) {
        // Se enviou uma foto nova
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $extesoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $extesoes_permitidas)) {
                $diretorio_imagens = dirname(__DIR__) . '/imagens';
                $base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                $base_projeto = dirname($base_url);

                if (!is_dir($diretorio_imagens)) {
                    mkdir($diretorio_imagens, 0777, true);
                }

                $novo_nome = uniqid('img_', true) . '.' . $extensao;
                $caminho_imagem = $base_projeto . '/imagens/' . $novo_nome;
                $caminho_arquivo = $diretorio_imagens . '/' . $novo_nome;
                move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_arquivo);

                // Se existia imagem antiga, deleta o arquivo físico do servidor
                if ($noticia['imagem']) {
                    $imagem_antiga = dirname(__DIR__) . '/' . ltrim(str_replace(['./', '../'], '', $noticia['imagem']), '/');
                    if (file_exists($imagem_antiga)) {
                        unlink($imagem_antiga);
                    }
                }
            } else {
                $erro = "Formato de imagem inválido.";
            }
        }

        if (empty($erro)) {
            $stmt = $pdo->prepare("UPDATE noticias SET titulo = ?, noticia = ?, imagem = ? WHERE id = ? AND autor = ?");
            $stmt->execute([$titulo, $conteudo, $caminho_imagem, $id, $autor_id]);
            header("Location:dashboard.php");
            exit();
        }
    } else {
        $erro = "Preencha os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Editar Publicação</h2>

        <?php if ($erro): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4"><?= $erro ?></div>
        <?php endif; ?>

        <form action="editar_noticia.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Título</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($noticia['titulo']) ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:ring-sky-500 focus:border-sky-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Conteúdo</label>
                <textarea name="noticia" rows="8" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border focus:ring-sky-500 focus:border-sky-500"><?= htmlspecialchars($noticia['noticia']) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Substituir Foto Atual (Opcional)</label>
                <?php if ($noticia['imagem']): ?>
                    <img src="<?= htmlspecialchars($noticia['imagem']) ?>" class="w-32 h-20 object-cover rounded my-2 shadow">
                <?php endif; ?>
                <input type="file" name="imagem" accept="image/*" class="mt-1 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
            </div>
            <div class="flex gap-4 pt-2">
                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-medium py-2 px-6 rounded-md transition-colors">Salvar Alterações</button>
                <a href="dashboard.php" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium py-2 px-6 rounded-md transition-colors text-center">Voltar</a>
            </div>
        </form>
    </div>
</body>
</html>