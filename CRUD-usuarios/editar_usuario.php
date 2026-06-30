<?php
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';
require_once '../conexao-funcoes/funcoes.php';

$id_usuario = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

// Busca os dados atuais do usuário
$stmt = $pdo->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = higienizar($_POST['nome']);
    $email = higienizar($_POST['email']);
    $senha_nova = $_POST['senha_nova'];

    if (!empty($nome) && !empty($email)) {
        // Se o usuário digitou uma nova senha, atualiza ela também
        if (!empty($senha_nova)) {
            $senha_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $senha_hash, $id_usuario]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $id_usuario]);
        }
        
        $_SESSION['usuario_nome'] = $nome; // Atualiza o nome na barra de navegação
        $sucesso = "Perfil atualizado com sucesso!";
    } else {
        $erro = "Preencha os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen p-6">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold text-slate-800 mb-4">Configurações da Conta</h2>
        
        <?php if ($sucesso): ?><div class="bg-green-100 text-green-700 p-2 rounded mb-4"><?= $sucesso ?></div><?php endif; ?>
        <?php if ($erro): ?><div class="bg-red-100 text-red-700 p-2 rounded mb-4"><?= $erro ?></div><?php endif; ?>

        <form action="editar_usuario.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium">Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">E-mail</label>
                <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Nova Senha (deixe em branco para não alterar)</label>
                <input type="password" name="senha_nova" class="w-full border p-2 rounded">
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-sky-600 text-white px-4 py-2 rounded">Salvar</button>
                <a href="../area-restrita/dashboard.php" class="bg-slate-200 text-slate-700 px-4 py-2 rounded">Voltar</a>
            </div>
        </form>
        <hr class="my-6">
        <div class="text-center">
            <a href="excluir_usuario.php" onclick="return confirm('ATENÇÃO: Isso apagará sua conta e todas as suas notícias permanentemente. Continuar?')" class="text-red-600 hover:underline text-sm">Excluir minha conta permanentemente</a>
        </div>
    </div>
</body>
</html>