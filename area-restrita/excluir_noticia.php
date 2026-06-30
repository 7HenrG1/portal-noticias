<?php
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';

$id = $_GET['id'] ?? null;
$autor_id = $_SESSION['usuario_id'];

if ($id) {
    // Busca para saber se existe e pegar o caminho da imagem antes de apagar
    $stmt = $pdo->prepare("SELECT imagem FROM noticias WHERE id = ? AND autor = ?");
    $stmt->execute([$id, $autor_id]);
    $noticia = $stmt->fetch();

    if ($noticia) {
        // Remove a foto do disco
        if ($noticia['imagem'] && file_exists($noticia['imagem'])) {
            unlink($noticia['imagem']);
        }

        // Deleta do banco de dados
        $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ? AND autor = ?");
        $stmt->execute([$id, $autor_id]);
    }
}

header('Location:dashboard.php');
exit();