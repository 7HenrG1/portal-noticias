<?php
/**
 * Limpa e higieniza strings para evitar problemas de segurança básicos
 */
function higienizar($dados) {
    return htmlspecialchars(trim($dados), ENT_QUOTES, 'UTF-8');
}

/**
 * Formata uma data do padrão do banco (Y-m-d H:i:s) para o padrão brasileiro (d/m/Y)
 */
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

/**
 * Limita o texto para gerar resumos de notícias
 */
function resumirTexto($texto, $limite = 140) {
    if (mb_strlen($texto) <= $limite) {
        return $texto;
    }
    return mb_strimwidth($texto, 0, $limite, '...');
}