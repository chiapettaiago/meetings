<?php
require __DIR__ . '/../config/conn.php';

if (!$meetingId || $NOTE_TITLE === '' || $NOTE_CONTENT === '') {
    header('Location: ' . BASE_URL . '/');
    exit;
}

$meeting = $pdo->prepare('SELECT id FROM meetings WHERE id = :id');
$meeting->execute([':id' => $meetingId]);

if (!$meeting->fetch()) {
    http_response_code(404);
    echo 'Reunião não encontrada';
    exit;
}

$stmt = $pdo->prepare('INSERT INTO notes (meeting_id, title, content) VALUES (:meeting_id, :title, :content)');
$stmt->execute([
    ':meeting_id' => $meetingId,
    ':title' => $NOTE_TITLE,
    ':content' => $NOTE_CONTENT,
]);

header('Location: ' . BASE_URL . '/reuniao/' . $meetingId);
exit;
