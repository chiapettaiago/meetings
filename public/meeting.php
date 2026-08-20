<?php
require __DIR__ . '/../config/conn.php';

$meetingQuery = $pdo->prepare('SELECT * FROM meetings WHERE id = :id');
$meetingQuery->execute([':id' => $meetingId]);
$meeting = $meetingQuery->fetch();

if (!$meeting) {
    http_response_code(404);
    echo 'Reunião não encontrada';
    exit;
}

$notesQuery = $pdo->prepare('SELECT * FROM notes WHERE meeting_id = :meeting_id ORDER BY created_at DESC, id DESC');
$notesQuery->execute([':meeting_id' => $meetingId]);
$notes = $notesQuery->fetchAll();
$title = htmlspecialchars($meeting['title'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= $title ?> | Meetings</title>
    <style>
        body { background: #f8fafc; color: #172033; }
        .meeting-card, .note-card { border: 0; border-radius: 1rem; }
        .meeting-meta { color: #667085; font-size: .9rem; }
        .note-card { border-left: 4px solid #818cf8; }
        .note-card p { white-space: pre-wrap; }
        #noteDialog { border: 0; border-radius: 1rem; box-shadow: 0 1.5rem 4rem rgba(23, 32, 51, .2); max-width: 32rem; padding: 0; width: calc(100% - 2rem); }
        #noteDialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px); }
        .note-form { padding: 1.75rem; }
        .note-form__header { border-bottom: 1px solid #e9ecef; margin: -1.75rem -1.75rem 1.5rem; padding: 1.5rem 1.75rem 1.25rem; }
        .note-form__actions { border-top: 1px solid #e9ecef; display: flex; gap: .75rem; justify-content: flex-end; margin: 1.5rem -1.75rem -1.75rem; padding: 1.25rem 1.75rem; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/templates/navbar.php'; ?>
    <main class="container py-5">
        <a class="btn btn-link px-0 mb-4 text-decoration-none" href="<?= BASE_URL ?>">&larr; Voltar para reuniões</a>
        <section class="card meeting-card shadow-sm p-4 p-md-5 mb-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div><p class="text-primary text-uppercase small fw-semibold mb-2">Reunião</p><h1 class="h2 fw-bold mb-2"><?= $title ?></h1></div>
                <span class="badge rounded-pill text-bg-light border text-dark fw-normal px-3 py-2"><?= htmlspecialchars($meeting['date'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <p class="text-secondary mb-0"><?= nl2br(htmlspecialchars($meeting['description'], ENT_QUOTES, 'UTF-8')) ?></p>
        </section>
        <div class="row g-4">
            <section class="col-lg-8 mx-auto">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3"><div><h2 class="h4 fw-bold mb-0">Notas</h2><span class="text-secondary small"><?= count($notes) ?> <?= count($notes) === 1 ? 'nota' : 'notas' ?></span></div><button class="btn btn-primary" type="button" onclick="document.getElementById('noteDialog').showModal()">Adicionar nota</button></div>
                <?php if ($notes): ?>
                    <div class="vstack gap-3"><?php foreach ($notes as $note): ?>
                        <article class="card note-card shadow-sm p-4"><h3 class="h6 fw-bold mb-2"><?= htmlspecialchars($note['title'], ENT_QUOTES, 'UTF-8') ?></h3><p class="text-secondary mb-2"><?= htmlspecialchars($note['content'], ENT_QUOTES, 'UTF-8') ?></p><time class="meeting-meta" datetime="<?= htmlspecialchars($note['created_at'], ENT_QUOTES, 'UTF-8') ?>">Registrada em <?= htmlspecialchars($note['created_at'], ENT_QUOTES, 'UTF-8') ?></time></article>
                    <?php endforeach; ?></div>
                <?php else: ?>
                    <div class="card note-card shadow-sm p-4 text-secondary">Ainda não há notas para esta reunião.</div>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <dialog id="noteDialog" aria-labelledby="noteDialogTitle">
        <form class="note-form" action="<?= BASE_URL ?>/add_note" method="post">
            <input type="hidden" name="meeting_id" value="<?= (int) $meeting['id'] ?>">
            <div class="note-form__header"><h2 class="h5 fw-bold mb-1" id="noteDialogTitle">Adicionar nota</h2><p class="text-secondary small mb-0">Registre decisões, encaminhamentos e pontos importantes.</p></div>
            <div class="mb-3"><label class="form-label fw-semibold" for="note-title">Título</label><input class="form-control" id="note-title" name="title" required></div>
            <div><label class="form-label fw-semibold" for="note-content">Conteúdo</label><textarea class="form-control" id="note-content" name="content" rows="6" required></textarea></div>
            <div class="note-form__actions"><button class="btn btn-light border" type="button" onclick="document.getElementById('noteDialog').close()">Cancelar</button><button class="btn btn-primary" type="submit">Salvar nota</button></div>
        </form>
    </dialog>
</body>
</html>
