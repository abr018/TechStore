<?php

// Função responsável por validar e guardar imagens
function guardarImagem(array $ficheiro): ?string
{
    // Verificar se foi selecionada uma imagem
    if ($ficheiro['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // Verificar possíveis erros durante o carregamento
    if ($ficheiro['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Erro ao carregar a imagem.");
    }

    // Limitar o tamanho da imagem a 2 MB
    if ($ficheiro['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException("A imagem não pode ultrapassar 2 MB.");
    }

    // Identificar o verdadeiro tipo do ficheiro
    $mime = (new finfo(FILEINFO_MIME_TYPE))
        ->file($ficheiro['tmp_name']);

    // Definir os formatos permitidos
    $formatos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    // Validar o formato e verificar se é uma imagem
    if (!isset($formatos[$mime]) ||
        !getimagesize($ficheiro['tmp_name'])) {

        throw new RuntimeException(
            "Apenas são permitidas imagens JPG, PNG e WEBP."
        );
    }

    // Gerar um nome único para evitar ficheiros duplicados
    $nomeImagem = bin2hex(random_bytes(16))
                  . '.' . $formatos[$mime];

    // Definir o destino da imagem
    $destino = __DIR__ . '/../uploads/' . $nomeImagem;

    // Mover a imagem para a pasta uploads
    if (!move_uploaded_file($ficheiro['tmp_name'], $destino)) {
        throw new RuntimeException("Não foi possível guardar a imagem.");
    }

    // Devolver o nome para guardar na base de dados
    return $nomeImagem;
}