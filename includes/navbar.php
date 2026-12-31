<?php
declare(strict_types=1);

$baseUrl = $baseUrl ?? '/portafolio-web';
$nombrePerfil = $perfil['nombre'] ?? 'Alianny Prieto';
$activeNav = $activeNav ?? 'inicio';

$currentLang = $lang ?? ($_SESSION['lang'] ?? ($_COOKIE['site_lang'] ?? 'es'));
$currentLang = in_array($currentLang, ['es', 'en'], true) ? $currentLang : 'es';
$nextLang = $currentLang === 'es' ? 'en' : 'es';

$query = $_GET;
$query['lang'] = $nextLang;
$requestPath = strtok((string) ($_SERVER['REQUEST_URI'] ?? ($baseUrl . '/index.php')), '?') ?: ($baseUrl . '/index.php');
$switchLangUrl = $requestPath . '?' . http_build_query($query);

$navItems = [
    'inicio'      => ['label' => t('nav.home'),         'href' => $baseUrl . '/index.php'],
    'proyectos'   => ['label' => t('nav.projects'),     'href' => $baseUrl . '/index.php#proyectos'],
    'tecnologias' => ['label' => t('nav.technologies'), 'href' => $baseUrl . '/views/technologies.php'],
    'contacto'    => ['label' => t('nav.contact'),      'href' => $baseUrl . '/views/contact.php'],
];
?>
<!-- Navbar Start -->
<div class="container p-0 site-navbar-wrap">
    <nav class="navbar navbar-expand-lg bg-secondary navbar-dark site-navbar" aria-label="<?= e(t('nav.aria_label')) ?>">
        <a href="<?= e($baseUrl) ?>/index.php" class="navbar-brand d-block d-lg-none">
            <?= e($nombrePerfil) ?>
        </a>

        <div class="d-flex align-items-center order-lg-3 ml-auto ml-lg-3">
            <div class="btn-group btn-group-sm" role="group" aria-label="<?= e(t('lang.aria_label')) ?>">
                <?php if ($currentLang === 'es'): ?>
                    <span class="btn btn-light font-weight-bold disabled" aria-current="true">ES</span>
                    <a href="<?= e($switchLangUrl) ?>" class="btn btn-outline-light">EN</a>
                <?php else: ?>
                    <a href="<?= e($switchLangUrl) ?>" class="btn btn-outline-light">ES</a>
                    <span class="btn btn-light font-weight-bold disabled" aria-current="true">EN</span>
                <?php endif; ?>
            </div>

            <button
                class="navbar-toggler ml-2"
                type="button"
                data-toggle="collapse"
                data-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="<?= e(t('nav.toggle_aria')) ?>"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
            <div class="navbar-nav m-auto">
                <?php foreach ($navItems as $key => $item): ?>
                    <?php $isActive = ($activeNav === $key); ?>
                    <a
                        href="<?= e($item['href']) ?>"
                        class="nav-item nav-link<?= $isActive ? ' active' : '' ?>"
                        <?= $isActive ? 'aria-current="page"' : '' ?>
                    >
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
</div>
<!-- Navbar End -->