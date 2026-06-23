<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/conexao.php';

try {
    $sqlPrincipal = "
        SELECT id, nome, cargo, empresa, texto, foto, tipo
        FROM depoimentos
        WHERE ativo = 1 AND destaque = 1
        ORDER BY RAND()
        LIMIT 1
    ";

    $principal = $pdo->query($sqlPrincipal)->fetch();

    if (!$principal) {
        $sqlPrincipal = "
            SELECT id, nome, cargo, empresa, texto, foto, tipo
            FROM depoimentos
            WHERE ativo = 1
            ORDER BY RAND()
            LIMIT 1
        ";

        $principal = $pdo->query($sqlPrincipal)->fetch();
    }

    if (!$principal) {
        echo json_encode([
            'principal' => null,
            'laterais' => []
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $sqlLaterais = "
        SELECT id, nome, cargo, empresa, texto, foto, tipo
        FROM depoimentos
        WHERE ativo = 1 AND id <> :id_principal
        ORDER BY RAND()
        LIMIT 3
    ";

    $stmt = $pdo->prepare($sqlLaterais);
    $stmt->execute([
        ':id_principal' => $principal['id']
    ]);

    $laterais = $stmt->fetchAll();

    echo json_encode([
        'principal' => $principal,
        'laterais' => $laterais
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $erro) {
    http_response_code(500);

    echo json_encode([
        'erro' => true,
        'mensagem' => 'Erro ao carregar depoimentos.'
    ], JSON_UNESCAPED_UNICODE);
}
