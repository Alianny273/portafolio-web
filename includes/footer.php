<?php
declare(strict_types=1);

$baseUrl = $baseUrl ?? '/portafolio-web';
$nombrePerfil = $perfil['nombre'] ?? 'Alianny Prieto';
$githubUrl = $perfil['github'] ?? 'https://github.com/Alianny273';
?>
<!-- Footer Start -->
<footer class="container site-footer py-4 bg-secondary text-center text-white">
    <div class="site-footer__links mb-2">
        <a href="<?= e($baseUrl) ?>/index.php">Inicio</a>
        <span class="mx-2" aria-hidden="true">·</span>
        <a href="<?= e($baseUrl) ?>/index.php#proyectos">Proyectos</a>
        <span class="mx-2" aria-hidden="true">·</span>
        <a href="<?= e($baseUrl) ?>/views/technologies.php">Tecnologías</a>
        <span class="mx-2" aria-hidden="true">·</span>
        <a href="<?= e($baseUrl) ?>/views/contact.php">Contáctame</a>
        <span class="mx-2" aria-hidden="true">·</span>
        <a href="<?= e($githubUrl) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
    </div>
    <p class="m-0 small text-white-50">
        &copy; <?= date('Y') ?> <strong class="text-white"><?= e($nombrePerfil) ?></strong>.
        Todos los derechos reservados.
    </p>
</footer>
<!-- Footer End -->