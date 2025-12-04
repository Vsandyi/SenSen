<?php
// get_item_details.php
header('Content-Type: application/json');

// Include database connection
include 'Senoras/db.php';

if (isset($_POST['item_id'])) {
    $itemId = $_POST['item_id'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
        $stmt->execute([$itemId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($item) {
            echo json_encode([
                'success' => true,
                'item' => $item
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Item not found'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No item ID provided'
    ]);
}
?>