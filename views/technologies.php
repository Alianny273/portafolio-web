<?php
declare(strict_types=1);

$baseUrl = '/portafolio-web';
$projectRoot = dirname(__DIR__);

require_once $projectRoot . '/config/portfolio.php';
require_once $projectRoot . '/includes/helpers.php';

$lang = currentLang($projectRoot);
$translations = loadTranslations($projectRoot, $lang);

require_once $projectRoot . '/php/technologies.php';

/**
 * @var array<string, string> $perfil
 * @var array<int, array{
 *     id: string,
 *     titulo: string,
 *     icono: string,
 *     resumen: string,
 *     items: array<int, array{nombre: string, nivel: string, uso: string}>
 * }> $categorias
 * @var list<string> $buenasPracticas
 */
$nombrePerfil = (string) ($perfil['nombre'] ?? 'Alianny Prieto');
$rolPerfil = (string) ($perfil['rol'] ?? '');
$githubPerfil = (string) ($perfil['github'] ?? '#');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
    <head>
        <meta charset="utf-8">
        <title><?= e(t('tech.title', ['name' => $nombrePerfil])) ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?= e(t('tech.meta_description', ['name' => $nombrePerfil])) ?>">

        <link href="<?= e($baseUrl) ?>/img/favicon.ico" rel="icon"> 
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:300;400;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/style.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/portfolio.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/nav-footer.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/technologies.css" rel="stylesheet">
    </head>

    <body>
        <div class="wrapper">
            <aside class="sidebar">
                <div class="sidebar-text d-flex flex-column h-100 justify-content-center text-center">
                    <img class="sidebar-avatar d-block mb-3" src="<?= e($baseUrl) ?>/img/estefany.jpg" alt="<?= e(t('common.avatar_alt', ['name' => $nombrePerfil])) ?>">
                    <h1 class="font-weight-bold"><?= e($nombrePerfil) ?></h1>
                    <p class="small mb-3"><?= e($rolPerfil) ?></p>
                    <p class="mb-4">
                        <?= e(t('tech.sidebar_bio')) ?>
                    </p>
                    <div class="d-flex justify-content-center mb-4">
                        <a class="btn btn-outline-light mr-2" href="<?= e($githubPerfil) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(t('common.github_aria')) ?>">
                            <i class="fab fa-github"></i>
                        </a>
                        <a class="btn btn-outline-light" href="<?= e($baseUrl) ?>/views/contact.php" aria-label="<?= e(t('tech.envelope_aria')) ?>">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                    <a href="<?= e($baseUrl) ?>/views/contact.php" class="btn btn-lg btn-block btn-primary mt-auto"><?= e(t('common.contact_cta')) ?></a>
                </div>
            </aside>

            <div class="content">
                <?php
                $activeNav = 'tecnologias';
                require $projectRoot . '/includes/navbar.php';
                ?>

                <!-- Header -->
                <header class="container page-header-banner py-5 px-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8 text-center text-md-left mb-3 mb-md-0">
                            <span class="badge badge-pill page-badge mb-2"><?= e(t('tech.badge')) ?></span>
                            <h2 class="h1 mb-1 text-white text-uppercase font-weight-bold"><?= e(t('tech.heading')) ?></h2>
                            <p class="mb-0 page-subtitle">
                                <?= e(t('tech.subtitle')) ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-center text-md-right">
                            <a href="<?= e($baseUrl) ?>/index.php#proyectos" class="btn btn-outline-light btn-sm font-weight-bold">
                                <?= e(t('common.view_projects')) ?> <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </header>

                <!-- Filtros y Tarjetas -->
                <main class="container bg-white py-5 px-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 tech-toolbar">
                        <h3 class="h4 font-weight-bold m-0"><?= e(t('tech.areas_heading')) ?></h3>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                            <input
                                type="search"
                                id="tech-search"
                                class="form-control form-control-sm"
                                style="width: 210px;"
                                placeholder="<?= e(t('tech.search_placeholder')) ?>"
                                aria-label="<?= e(t('tech.search_aria')) ?>"
                            >
                            <div class="tech-filter-group" role="group" aria-label="<?= e(t('tech.filter_aria')) ?>">
                                <button type="button" class="btn btn-sm btn-primary tech-filter active" data-tech="all" aria-pressed="true"><?= e(t('tech.filter_all')) ?></button>
                                <button type="button" class="btn btn-sm btn-outline-primary tech-filter" data-tech="backend" aria-pressed="false"><?= e(t('tech.filter_backend')) ?></button>
                                <button type="button" class="btn btn-sm btn-outline-primary tech-filter" data-tech="frontend" aria-pressed="false"><?= e(t('tech.filter_frontend')) ?></button>
                                <button type="button" class="btn btn-sm btn-outline-primary tech-filter" data-tech="db" aria-pressed="false"><?= e(t('tech.filter_db')) ?></button>
                                <button type="button" class="btn btn-sm btn-outline-primary tech-filter" data-tech="bi" aria-pressed="false"><?= e($lang === 'en' ? 'BI / Data' : 'BI / Datos') ?></button>
                                <button type="button" class="btn btn-sm btn-outline-primary tech-filter" data-tech="tools" aria-pressed="false"><?= e(t('tech.filter_tools')) ?></button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <?php foreach (($categorias ?? []) as $cat): ?>
                            <section class="col-md-6 mb-4 tech-group" data-group="<?= e((string) ($cat['id'] ?? '')) ?>">
                                <div class="tech-card">
                                    <div class="tech-card__header">
                                        <span class="tech-card__icon">
                                            <i class="<?= e((string) ($cat['icono'] ?? '')) ?> fa-lg"></i>
                                        </span>
                                        <h4 class="h5 font-weight-bold m-0"><?= e((string) ($cat['titulo'] ?? '')) ?></h4>
                                    </div>
                                    <p class="small text-muted mb-2"><?= e((string) ($cat['resumen'] ?? '')) ?></p>

                                    <ul class="list-unstyled m-0">
                                        <?php foreach (($cat['items'] ?? []) as $item): ?>
                                            <li class="tech-item">
                                                <div class="tech-item__top">
                                                    <strong class="text-dark"><?= e((string) ($item['nombre'] ?? '')) ?></strong>
                                                    <span class="tech-item__badge"><?= e((string) ($item['nivel'] ?? '')) ?></span>
                                                </div>
                                                <p class="small mb-0 mt-1 text-muted"><?= e((string) ($item['uso'] ?? '')) ?></p>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </section>
                        <?php endforeach; ?>
                    </div>

                    <p id="tech-empty" class="text-center text-muted py-4 d-none">
                        <?= e(t('tech.empty')) ?>
                    </p>

                    <hr class="my-4">

                    <div class="tech-practices">
                        <h3 class="h5 font-weight-bold mb-3">
                            <i class="fas fa-check-circle text-primary mr-2"></i><?= e(t('tech.practices_heading')) ?>
                        </h3>
                        <ul class="mb-0 pl-3">
                            <?php foreach (($buenasPracticas ?? []) as $bp): ?>
                                <li class="mb-2"><?= e((string) $bp) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </main>

                <?php require $projectRoot . '/includes/footer.php'; ?>
            </div>
        </div>

        <a href="#" class="back-to-top" aria-label="<?= e(t('common.back_to_top')) ?>"><i class="fa fa-angle-double-up"></i></a>

        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
        <!-- <script src="<?= e($baseUrl) ?>/lib/easing/easing.min.js"></script>
        <script src="<?= e($baseUrl) ?>/lib/waypoints/waypoints.min.js"></script> -->
        <script src="<?= e($baseUrl) ?>/js/main.js"></script>
        <script src="<?= e($baseUrl) ?>/js/technologies.js"></script>
    </body>
</html>