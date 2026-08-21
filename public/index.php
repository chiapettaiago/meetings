<?php
    require __DIR__ . '/../config/conn.php';

    $stmt = $pdo->prepare("SELECT * FROM meetings");
    $stmt->execute();
    $meetings = $stmt->fetchAll();

    $title = "Meetings";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= $title ?></title>
    <style>
        body { background-color: #f8fafc; }
        .meetings-card { border: 0; border-radius: 1rem; overflow: hidden; }
        .meetings-table thead th {
            background: #f8fafc;
            border-bottom: 1px solid #e9ecef;
            color: #6c757d;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .06em;
            padding: 1rem 1.5rem;
            text-transform: uppercase;
        }
        .meetings-table tbody td { padding: 1.125rem 1.5rem; }
        .meetings-table tbody tr { border-color: #f1f3f5; }
        .meetings-table tbody tr:hover { background-color: #f8f9ff; }
        .meeting-link { color: inherit; text-decoration: none; }
        .meeting-link:hover { color: #4f46e5; text-decoration: underline; }
        #meetingDialog {
            background: #fff;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 1.5rem 4rem rgba(23, 32, 51, .2);
            color: #172033;
            max-width: 34rem;
            padding: 0;
            width: calc(100% - 2rem);
        }
        #meetingDialog::backdrop { background: rgba(15, 23, 42, .55); backdrop-filter: blur(3px); }
        .meeting-form { padding: 1.75rem; }
        .meeting-form__header { border-bottom: 1px solid #e9ecef; margin: -1.75rem -1.75rem 1.5rem; padding: 1.5rem 1.75rem 1.25rem; }
        .meeting-form__title { font-size: 1.25rem; font-weight: 700; margin: 0 0 .25rem; }
        .meeting-form__subtitle { color: #6c757d; font-size: .9rem; margin: 0; }
        .meeting-form .form-label { color: #344054; font-size: .875rem; font-weight: 600; }
        .meeting-form .form-control { border-color: #d9dee7; padding: .7rem .875rem; }
        .meeting-form .form-control:focus { border-color: #818cf8; box-shadow: 0 0 0 .25rem rgba(79, 70, 229, .15); }
        .meeting-form textarea.form-control { min-height: 7rem; resize: vertical; }
        .meeting-form__actions { border-top: 1px solid #e9ecef; display: flex; gap: .75rem; justify-content: flex-end; margin: 1.5rem -1.75rem -1.75rem; padding: 1.25rem 1.75rem; }
        @media (max-width: 575.98px) {
            .meetings-card { background: transparent; box-shadow: none !important; overflow: visible; }
            .meetings-table, .meetings-table tbody, .meetings-table tr, .meetings-table td { display: block; width: 100%; }
            .meetings-table thead { display: none; }
            .meetings-table tbody tr {
                background: #fff;
                border: 1px solid #e9ecef;
                border-radius: .75rem;
                box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
                margin-bottom: 1rem;
                padding: .5rem 0;
            }
            .meetings-table tbody td {
                border: 0;
                display: flex;
                gap: 1rem;
                justify-content: space-between;
                padding: .625rem 1rem;
                text-align: right;
            }
            .meetings-table tbody td::before {
                color: #6c757d;
                content: attr(data-label);
                font-size: .75rem;
                font-weight: 700;
                letter-spacing: .04em;
                text-align: left;
                text-transform: uppercase;
            }
            .meeting-form { padding: 1.25rem; }
            .meeting-form__header { margin: -1.25rem -1.25rem 1.25rem; padding: 1.25rem; }
            .meeting-form__actions { margin: 1.25rem -1.25rem -1.25rem; padding: 1rem 1.25rem; }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../public/templates/navbar.php'; ?>
    <dialog id="meetingDialog" aria-labelledby="meetingDialogTitle">
        <form class="meeting-form" action="<?= BASE_URL ?>/add_meeting" method="POST">
            <div class="meeting-form__header">
                <h2 class="meeting-form__title" id="meetingDialogTitle">Adicionar reunião</h2>
                <p class="meeting-form__subtitle">Preencha os detalhes para registrar um novo encontro.</p>
            </div>

            <div class="mb-3">
                <label class="form-label" for="title">Título</label>
                <input class="form-control" type="text" id="title" name="title" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="description">Descrição</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>

            <div>
                <label class="form-label" for="date">Data</label>
                <input class="form-control" type="date" id="date" name="date" required>
            </div>

            <div class="meeting-form__actions">
                <button class="btn btn-light border" type="button" onclick="document.getElementById('meetingDialog').close()">Cancelar</button>
                <button class="btn btn-primary px-4" type="submit">Salvar</button>
            </div>
        </form>
    </dialog>

    <main class="container-fluid px-3 px-md-4 px-xl-5 py-5">
        <div class="d-flex align-items-start align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1 fw-bold">Reuniões</h1>
                <p class="text-secondary mb-0">Acompanhe os próximos encontros.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="badge rounded-pill text-bg-light border text-dark fw-normal px-3 py-2 d-none d-sm-inline-block"><?= count($meetings) ?> no total</span>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('meetingDialog').showModal()">Adicionar reunião</button>
            </div>
        </div>

        <section class="card meetings-card shadow-sm">
            <div class="table-responsive">
                <table class="table meetings-table align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col">Título</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Data</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($meetings as $meeting): ?>
                        <tr>
                            <td class="fw-semibold text-dark" data-label="Título"><a class="meeting-link" href="<?= BASE_URL ?>/reuniao/<?= (int) $meeting['id'] ?>"><?= htmlspecialchars($meeting['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
                            <td class="text-secondary" data-label="Descrição"><?= htmlspecialchars($meeting['description'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Data"><span class="badge rounded-pill text-bg-light border text-dark fw-normal px-3 py-2"><?= htmlspecialchars(date('d/m/Y', strtotime($meeting['date'])), ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <a href="<?= BASE_URL ?>/edit/<?= $meeting['id'] ?>">Editar</a>
                                <a href="<?= BASE_URL ?>/delete/<?= $meeting['id'] ?>">Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
