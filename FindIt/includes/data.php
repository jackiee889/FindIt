<?php
declare(strict_types=1);

function getItems(PDO $pdo, string $type = 'all', string $keyword = '', string $status = ''): array
{
    $sql = "SELECT i.*, u.full_name
            FROM items i
            LEFT JOIN users u ON u.id = i.user_id
            WHERE 1=1";
    $params = [];

    if (in_array($type, ['lost', 'found'], true)) {
        $sql .= " AND i.item_type = ?";
        $params[] = $type;
    }
    if ($keyword !== '') {
        $sql .= " AND (i.item_name LIKE ? OR i.description LIKE ? OR i.location LIKE ?)";
        $like = '%' . $keyword . '%';
        array_push($params, $like, $like, $like);
    }
    if ($status !== '') {
        $sql .= " AND i.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY i.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getItemById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    return $item ?: null;
}

function createItem(PDO $pdo, array $data): int
{
    $sql = "INSERT INTO items
            (user_id, item_type, item_name, category, description, location, contact, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['user_id'], $data['item_type'], $data['item_name'],
        $data['category'], $data['description'], $data['location'],
        $data['contact'], $data['status']
    ]);
    return (int)$pdo->lastInsertId();
}

function updateItem(PDO $pdo, int $id, array $data): bool
{
    $sql = "UPDATE items SET item_type=?, item_name=?, category=?, description=?,
            location=?, contact=?, status=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['item_type'], $data['item_name'], $data['category'],
        $data['description'], $data['location'], $data['contact'],
        $data['status'], $id
    ]);
    return $stmt->rowCount() > 0;
}

function deleteItem(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

function createClaim(PDO $pdo, int $itemId, string $claimantName, string $contact, string $details): int
{
    $stmt = $pdo->prepare(
        "INSERT INTO claims (item_id, claimant_name, contact, details)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$itemId, $claimantName, $contact, $details]);
    return (int)$pdo->lastInsertId();
}

function getClaims(PDO $pdo): array
{
    $sql = "SELECT c.*, i.item_name
            FROM claims c JOIN items i ON i.id = c.item_id
            ORDER BY c.created_at DESC";
    return $pdo->query($sql)->fetchAll();
}
