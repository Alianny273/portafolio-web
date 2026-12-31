<?php
declare(strict_types=1);

$baseUrl = '/portafolio-web';
$projectRoot = dirname(__DIR__);

require_once $projectRoot . '/config/portfolio.php';
require_once $projectRoot . '/includes/helpers.php';
require_once $projectRoot . '/includes/contact_handler.php';
require_once $projectRoot . '/php/contact.php';

$lang = currentLang($projectRoot);
$translations = loadTranslations($projectRoot, $lang);

/**
- @var array<string, string> $perfil
- @var array<int, array{icono: string, titulo: string, valor: string, href: ?string}> $contactoInfo
 */
$nombrePerfil = (string) ($perfil['nombre'] ?? 'Alianny Prieto');
$rolPerfil = (string) ($perfil['rol'] ?? '');
$githubPerfil = (string) ($perfil['github'] ?? '#');
$resultadoContacto = handleContactForm($perfil);
$errorKeys = is_array($resultadoContacto['error_keys'] ?? null) ? $resultadoContacto['error_keys'] : [];
$exitoKey  = is_string($resultadoContacto['success_key'] ?? null) ? $resultadoContacto['success_key'] : null;
$form      = is_array($resultadoContacto['form'] ?? null)
    ? $resultadoContacto['form']
    : ['nombre' => '', 'correo' => '', 'asunto' => '', 'mensaje' => ''];

$formAction = $baseUrl . '/views/contact.php' . ($lang === 'en' ? '?lang=en' : '');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
    <head>
        <meta charset="utf-8">
        <title><?= e(t('contact.title', ['name' => $nombrePerfil])) ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?= e(t('contact.meta_description', ['name' => $nombrePerfil])) ?>">

        <link href="<?= e($baseUrl) ?>/img/favicon.ico" rel="icon"> 
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:300;400;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/style.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/portfolio.css" rel="stylesheet">
        <link href="<?= e($baseUrl) ?>/css/nav-footer.css" rel="stylesheet">
    </head>

    <body>
        <div class="wrapper">
            <aside class="sidebar">
                <div class="sidebar-text d-flex flex-column h-100 justify-content-center text-center">
                    <img class="sidebar-avatar d-block mb-3" src="<?= e($baseUrl) ?>/img/estefany.jpg" alt="<?= e(t('common.avatar_alt', ['name' => $nombrePerfil])) ?>">
                    <h1 class="font-weight-bold"><?= e($nombrePerfil) ?></h1>
                    <p class="small mb-3"><?= e($rolPerfil) ?></p>
                    <p class="mb-4">
                        <?= e(t('contact.sidebar_bio')) ?>
                    </p>
                    <div class="d-flex justify-content-center mb-4">
                        <a class="btn btn-outline-light mr-2" href="<?= e($githubPerfil) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(t('common.github_aria')) ?>">
                            <i class="fab fa-github"></i>
                        </a>
                        <a class="btn btn-outline-light" href="<?= e($baseUrl) ?>/index.php" aria-label="<?= e(t('contact.back_portfolio_aria')) ?>">
                            <i class="fas fa-briefcase"></i>
                        </a>
                    </div>
                    <a href="<?= e($baseUrl) ?>/index.php#proyectos" class="btn btn-lg btn-block btn-primary mt-auto"><?= e(t('common.view_projects')) ?></a>
                </div>
            </aside>

            <div class="content">
                <?php
                $activeNav = 'contacto';
                require $projectRoot . '/includes/navbar.php';
                ?>

                <!-- Page Header -->
                <header class="container page-header-banner py-5 px-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-7 text-center text-md-left mb-3 mb-md-0">
                            <span class="badge badge-pill page-badge mb-2"><?= e(t('contact.badge')) ?></span>
                            <h2 class="h1 mb-1 text-white text-uppercase font-weight-bold"><?= e(t('contact.heading')) ?></h2>
                            <p class="mb-0 page-subtitle">
                                <?= e(t('contact.subtitle')) ?>
                            </p>
                        </div>
                        <div class="col-md-5 text-center text-md-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center justify-content-md-end page-breadcrumb p-0 m-0">
                                    <li class="breadcrumb-item"><a href="<?= e($baseUrl) ?>/index.php"><?= e(t('contact.breadcrumb_home')) ?></a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?= e(t('contact.breadcrumb_current')) ?></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </header>

                <!-- Datos y Formulario -->
                <main class="container bg-white py-5 px-4">
                    <div class="row pb-4">
                        <?php foreach (($contactoInfo ?? []) as $info): ?>
                            <div class="col-sm-4 text-center mb-3">
                                <i class="<?= e((string) ($info['icono'] ?? '')) ?> mb-2 text-primary"></i>
                                <h3 class="h5 font-weight-bold"><?= e((string) ($info['titulo'] ?? '')) ?></h3>
                                <p class="mb-0">
                                    <?php if (!empty($info['href'])): ?>
                                        <a href="<?= e((string) $info['href']) ?>"><?= e((string) ($info['valor'] ?? '')) ?></a>
                                    <?php else: ?>
                                        <?= e((string) ($info['valor'] ?? '')) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr class="my-4">

                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <?php if ($exitoKey !== null): ?>
                                <div class="alert alert-success" role="alert">
                                    <strong><?= e(t('contact.success_title')) ?></strong>
                                    <?= e(t($exitoKey)) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($errorKeys !== []): ?>
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0 pl-3">
                                        <?php foreach ($errorKeys as $errKey): ?>
                                            <li><?= e(t((string) $errKey)) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="<?= e($formAction) ?>" id="contactForm">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                                <!-- Honeypot oculto contra spam -->
                                <div class="d-none" aria-hidden="true">
                                    <label for="website"><?= e(t('contact.honeypot_label')) ?></label>
                                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="name"><?= e(t('contact.label_name')) ?></label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?= e((string) ($form['nombre'] ?? '')) ?>" placeholder="<?= e(t('contact.placeholder_name')) ?>" required minlength="2" maxlength="100">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email"><?= e(t('contact.label_email')) ?></label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= e((string) ($form['correo'] ?? '')) ?>" placeholder="<?= e(t('contact.placeholder_email')) ?>" required maxlength="160">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="subject"><?= e(t('contact.label_subject')) ?></label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?= e((string) ($form['asunto'] ?? '')) ?>" placeholder="<?= e(t('contact.placeholder_subject')) ?>" required minlength="3" maxlength="140">
                                </div>

                                <div class="form-group">
                                    <label for="message"><?= e(t('contact.label_message')) ?></label>
                                    <textarea class="form-control" id="message" name="message" rows="6" placeholder="<?= e(t('contact.placeholder_message')) ?>" required minlength="10" maxlength="2500"><?= e((string) ($form['mensaje'] ?? '')) ?></textarea>
                                </div>

                                <button class="btn btn-primary btn-lg px-4" type="submit" id="sendMessageButton">
                                    <i class="fas fa-paper-plane mr-2"></i><?= e(t('contact.submit')) ?>
                                </button>
                            </form>
                        </div>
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
        <script src="<?= e($baseUrl) ?>/js/main.js"></script>
    </body>
</html>