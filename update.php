<?php
require_once('./config/database.php');

try {
    $sql = "UPDATE products set category_id = ?, name = ?, price = ?, stock = ? where id = ?";
    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);
    // Execute with values
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt->execute([
            $_POST['category_id'],
            $_POST['name'],
            $_POST['price'],
            $_POST['stock'],
            $_POST['id']
        ]);

        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>