<?php
require_once('./config/database.php');

try {
    $sql = "DELETE from products where id = ?";
    // Prepare the SQL query template
    $stmt = $pdo->prepare($sql);
    // Execute with values
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt->execute([
            $_POST['id']
        ]);

        header("Location: index.php");
        exit;
    }
    // echo $row['id'];
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>