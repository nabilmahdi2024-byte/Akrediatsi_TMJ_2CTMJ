<?php
// Direct database test
$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=akreditasi',
    'root',
    ''
);

// Check users
$result = $pdo->query('SELECT id, name, email, role_id FROM users LIMIT 5');
$users = $result->fetchAll(PDO::FETCH_ASSOC);
echo "✓ Users in database:\n";
foreach ($users as $user) {
    echo "  - ID {$user['id']}: {$user['email']} (name: {$user['name']}, role_id: {$user['role_id']})\n";
}

// Check criteria
$result = $pdo->query('SELECT id, order_number, name, description FROM criteria ORDER BY order_number');
$criteria = $result->fetchAll(PDO::FETCH_ASSOC);
echo "\n✓ Criteria in database:\n";
foreach ($criteria as $c) {
    echo "  - #{$c['order_number']}: {$c['name']}\n";
}

// Check document items
$result = $pdo->query('SELECT criterion_id, COUNT(*) as count FROM document_items GROUP BY criterion_id ORDER BY criterion_id');
$counts = $result->fetchAll(PDO::FETCH_ASSOC);
echo "\n✓ DocumentItems per Criterion:\n";
foreach ($counts as $c) {
    echo "  - Criterion {$c['criterion_id']}: {$c['count']} items\n";
}

// Check documents
$result = $pdo->query('SELECT COUNT(*) as total FROM documents');
$docs = $result->fetch(PDO::FETCH_ASSOC);
echo "\n✓ Total documents: {$docs['total']}\n";

echo "\n✓ Database connection test complete\n";
