<?php
    $title = 'Sobre';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= $title ?> | Meetings</title>
    <style>
        :root { --brand: #4f46e5; --brand-dark: #3730a3; }
        body { background: #f8fafc; color: #172033; }
        .about-hero { background: linear-gradient(125deg, var(--brand-dark), var(--brand)); border-radius: 1.5rem; color: #fff; overflow: hidden; position: relative; }
        .about-hero::after { background: rgba(255, 255, 255, .08); border-radius: 50%; content: ''; height: 22rem; position: absolute; right: -7rem; top: -10rem; width: 22rem; }
        .about-hero > * { position: relative; z-index: 1; }
        .feature-card { border: 0; border-radius: 1rem; height: 100%; }
        .feature-icon { align-items: center; background: #eef2ff; border-radius: .875rem; color: var(--brand); display: inline-flex; font-size: 1.25rem; font-weight: 700; height: 3rem; justify-content: center; width: 3rem; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/templates/navbar.php'; ?>

    <main class="container-fluid px-3 px-md-4 px-xl-5 py-5">
        <section class="about-hero p-4 p-md-5 mb-5">
            <span class="badge rounded-pill text-bg-light text-primary mb-3 px-3 py-2">Meetings</span>
            <div class="col-lg-7 px-0">
                <h1 class="display-5 fw-bold mb-3">Reuniões mais claras, equipes mais alinhadas.</h1>
                <p class="lead mb-4 text-white-50">Um espaço simples para reunir compromissos, registrar contexto e manter todos na mesma página.</p>
                <a class="btn btn-light btn-lg px-4" href="<?= BASE_URL ?>">Ver reuniões</a>
            </div>
        </section>

        <section class="row align-items-center g-4 g-lg-5 mb-5">
            <div class="col-lg-5">
                <p class="text-primary fw-semibold text-uppercase small mb-2">Nossa proposta</p>
                <h2 class="fw-bold mb-3">Menos procura, mais contexto.</h2>
                <p class="text-secondary mb-0">O Meetings organiza as informações essenciais de cada encontro em um único lugar, tornando a rotina da equipe mais simples e previsível.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-md-4"><article class="card feature-card shadow-sm p-4"><span class="feature-icon mb-3">01</span><h3 class="h5 fw-bold">Centralizado</h3><p class="text-secondary small mb-0">Encontre todas as reuniões em um só lugar.</p></article></div>
                    <div class="col-md-4"><article class="card feature-card shadow-sm p-4"><span class="feature-icon mb-3">02</span><h3 class="h5 fw-bold">Objetivo</h3><p class="text-secondary small mb-0">Tenha o assunto e os detalhes sempre à mão.</p></article></div>
                    <div class="col-md-4"><article class="card feature-card shadow-sm p-4"><span class="feature-icon mb-3">03</span><h3 class="h5 fw-bold">Organizado</h3><p class="text-secondary small mb-0">Acompanhe os encontros por data com facilidade.</p></article></div>
                </div>
            </div>
        </section>

        <footer class="border-top pt-4 text-secondary small">Meetings — organização para boas conversas.</footer>
    </main>
</body>
</html>
