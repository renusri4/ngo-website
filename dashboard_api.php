<?php
require_once 'db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

header('Content-Type: application/json');

if ($action === 'stats') {
    $donations = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    $volunteers = $pdo->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
    $contacts = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $total_amount = $pdo->query("SELECT SUM(amount) FROM donations")->fetchColumn();

    echo json_encode([
        'donations' => $donations,
        'volunteers' => $volunteers,
        'contacts' => $contacts,
        'total_amount' => number_format($total_amount, 2)
    ]);
}
elseif ($action === 'donations') {
    $stmt = $pdo->query("SELECT * FROM donations ORDER BY created_at DESC LIMIT 50");
    echo json_encode($stmt->fetchAll());
}
elseif ($action === 'volunteers') {
    $stmt = $pdo->query("SELECT * FROM volunteers ORDER BY created_at DESC LIMIT 50");
    echo json_encode($stmt->fetchAll());
}
elseif ($action === 'contacts') {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 50");
    echo json_encode($stmt->fetchAll());
}
elseif ($action === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true);
    $table = $data['table'] ?? '';
    $id = $data['id'] ?? '';

    if (in_array($table, ['donations', 'volunteers', 'contacts']) && is_numeric($id)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        } catch(Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
elseif ($action === 'query') {
    $data = json_decode(file_get_contents('php://input'), true);
    $sql = $data['sql'] ?? '';

    try {
        $stmt = $pdo->query($sql);
        $results = $stmt->fetchAll();
        echo json_encode(['results' => $results]);
    } catch(Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>
