<?php
require_once '../conexao-funcoes/conexao.php';
require_once '../conexao-funcoes/verifica_login.php';

$id_usuario = $_SESSION['usuario_id'];

// 1. Opcional: Buscar imagens das notícias deste usuário para apagar do disco rígido
$stmt = $pdo->prepare("SELECT imagem FROM noticias WHERE autor = ?");
$stmt->execute([$id_usuario]);
$noticias = $stmt->fetchAll();

foreach ($noticias as $n) {
    if ($n['imagem'] && file_exists($n['imagem'])) {
        unlink($n['imagem']);
    }
}

// 2. Deleta o usuário do banco (o CASCADE apagará as linhas de notícias automaticamente)
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id_usuario]);

// 3. Destrói a sessão e desloga
session_start();
session_unset();
session_destroy();

header('Location:../index.php');
exit();