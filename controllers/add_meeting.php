<?php 
    require __DIR__ . '/../config/conn.php';

    $stmt = $pdo->prepare("INSERT INTO meetings (title, description, date) VALUES (:title, :description, :date)");
    $stmt->execute([
        ':title' => $TITLE,
        ':description' => $DESCRIPTION,
        ':date' => $DATE,
    ]);

    header('Location:' . BASE_URL . '/');
    exit;
?>