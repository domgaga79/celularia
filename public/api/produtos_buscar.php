<?php
require_once __DIR__ . '/../../app/auth.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT id,nome,tipo,categoria,codigo_barras,imei_serial,preco,custo,estoque,garantia_dias FROM produtos WHERE ativo=1";
if ($q !== '') {
    $sql .= " AND (nome LIKE ? OR codigo_barras LIKE ? OR categoria LIKE ? OR imei_serial LIKE ?)";
    $params = ["%$q%","%$q%","%$q%","%$q%"];
}
$sql .= " ORDER BY nome LIMIT 80";
$stmt = db()->prepare($sql);
$stmt->execute($params);
echo json_encode(['ok'=>true,'produtos'=>$stmt->fetchAll()], JSON_UNESCAPED_UNICODE);
