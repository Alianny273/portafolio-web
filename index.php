<?php
declare(strict_types=1);

$baseUrl = '/portafolio-web';
$projectRoot = __DIR__;

require_once $projectRoot . '/config/portfolio.php';
require_once $projectRoot . '/includes/helpers.php';
require_once $projectRoot . '/php/contact.php';

$lang = currentLang($projectRoot);
$translations = loadTranslations($projectRoot, $lang);

/**
 * @var array<string, string> $perfil
 */
$nombrePerfil = (string) ($perfil['nombre'] ?? 'Alianny Prieto');
$rolPerfil = (string) ($perfil['rol'] ?? '');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
    <head>
        <meta charset="utf-8">
        <title><?= e(t('index.title', ['name' => $nombrePerfil])) ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="portafolio, desarrollo web, PHP, JavaScript, React, Spring Boot, SQL">
        <meta name="description" content="<?= e(t('index.meta_description', ['name' => $nombrePerfil])) ?>">

        <!-- Favicon -->
        <link href="img/favicon.ico" rel="icon">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:300;400;600;700;800&display=swap" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <!-- Bootstrap & Estilos -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <link href="css/portfolio.css" rel="stylesheet">
        <link href="css/nav-footer.css" rel="stylesheet">
    </head>

    <body>
        <div class="wrapper">
            <aside class="sidebar">
                <div class="sidebar-text d-flex flex-column h-100 justify-content-center text-center">
                    <img class="sidebar-avatar d-block mb-3" src="img/estefany.jpg" alt="<?= e(t('common.avatar_alt', ['name' => $nombrePerfil])) ?>">
                    <h1 class="font-weight-bold"><?= e($nombrePerfil) ?></h1>
                    <p class="small mb-3"><?= e($rolPerfil) ?></p>
                    <p class="mb-4">
                        <?= e(t('index.bio_p1')) ?>
                        <br><br>
                        <?= e(t('index.bio_p2')) ?>
                    </p>
                    <a href="views/contact.php" class="btn btn-lg btn-block btn-primary mt-auto"><?= e(t('common.contact_cta')) ?></a>
                </div>
            </aside>

            <div class="content">
                <?php
                $activeNav = 'inicio';
                require __DIR__ . '/includes/navbar.php';
                ?>

                <!-- Carousel Start -->
                <div class="container p-0">
                    <div id="blog-carousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <!-- Slide 1 -->
                            <div class="carousel-item active">
                                <img class="w-100" src="img/carousel-1.jpg" alt="<?= e(t('carousel.slide1_alt')) ?>">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <h2 class="mb-3 text-white font-weight-bold">
                                        <?= e(t('carousel.slide1_title')) ?>
                                    </h2>
                                    <div class="d-flex text-white">
                                        <small class="mr-2"><i class="fa fa-calendar-alt"></i> <?= e(t('carousel.year')) ?></small>
                                        <small class="mr-2"><i class="fa fa-folder"></i> <?= e(t('carousel.slide1_folder')) ?></small>
                                        <small class="mr-2"><i class="fa fa-comments"></i> <?= e(t('carousel.slide1_tag')) ?></small>
                                    </div>
                                    <a href="#proyectos" class="btn btn-lg btn-outline-light mt-4"><?= e(t('common.view_projects')) ?></a>
                                </div>
                            </div>

                            <!-- Slide 2 -->
                            <div class="carousel-item">
                                <img class="w-100" src="img/carousel-2.jpg" alt="<?= e(t('carousel.slide2_alt')) ?>">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <h2 class="text-white font-weight-bold">
                                        <?= e(t('carousel.slide2_title')) ?>
                                    </h2>
                                    <div class="d-flex text-white">
                                        <small class="mr-2"><i class="fa fa-calendar-alt"></i> <?= e(t('carousel.year')) ?></small>
                                        <small class="mr-2"><i class="fa fa-folder"></i> <?= e(t('carousel.slide2_folder')) ?></small>
                                        <small class="mr-2"><i class="fa fa-comments"></i> <?= e(t('carousel.slide2_tag')) ?></small>
                                    </div>
                                    <a href="#proyectos" class="btn btn-lg btn-outline-light mt-4"><?= e(t('common.view_projects')) ?></a>
                                </div>
                            </div>

                            <!-- Slide 3 -->
                            <div class="carousel-item">
                                <img class="w-100" src="img/blog-1.jpg" alt="<?= e(t('carousel.slide3_alt')) ?>">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <h2 class="text-white font-weight-bold">
                                        <?= e(t('carousel.slide3_title')) ?>
                                    </h2>
                                    <div class="d-flex text-white">
                                        <small class="mr-2"><i class="fa fa-calendar-alt"></i> <?= e(t('carousel.year')) ?></small>
                                        <small class="mr-2"><i class="fa fa-folder"></i> <?= e(t('carousel.slide3_folder')) ?></small>
                                        <small class="mr-2"><i class="fa fa-comments"></i> <?= e(t('carousel.slide3_tag')) ?></small>
                                    </div>
                                    <a href="#proyectos" class="btn btn-lg btn-outline-light mt-4"><?= e(t('common.view_projects')) ?></a>
                                </div>
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#blog-carousel" data-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </a>
                        <a class="carousel-control-next" href="#blog-carousel" data-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </a>
                    </div>
                </div>
                <!-- Carousel End -->

                <!-- Proyectos Start -->
                <div class="container bg-white pt-5" id="proyectos">
                    <!-- Proyecto 1 -->
                    <div class="row blog-item px-3 pb-5 project-card" data-category="frontend">
                        <div class="col-md-5">
                            <img class="img-fluid mb-4 mb-md-0" src="img/maypostres.jpeg" alt="MayPostres">
                        </div>
                        <div class="col-md-7">
                            <h3 class="mt-md-4 px-md-3 mb-2 py-2 bg-white font-weight-bold">
                                <?= e(t('projects.1.title')) ?>
                            </h3>
                            <div class="d-flex mb-3">
                                <small class="mr-2 text-muted"><i class="fa fa-calendar-alt"></i> 2026</small>
                                <small class="mr-2 text-muted"><i class="fa fa-folder"></i> <?= e(t('projects.category_web')) ?></small>
                                <small class="mr-2 text-muted"><i class="fa fa-comments"></i> <?= e(t('projects.stack_web')) ?></small>
                            </div>
                            <p>
                                <?= e(t('projects.1.desc')) ?>
                            </p>
                            <a class="btn btn-link p-0" href="https://github.com/Alianny273/Maypostres.git" target="_blank" rel="noopener noreferrer">
                                <?= e(t('projects.view_repo')) ?> <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Proyecto 2 -->
                    <div class="row blog-item px-3 pb-5 project-card" data-category="frontend">
                        <div class="col-md-5">
                            <img class="img-fluid mb-4 mb-md-0" src="img/kelmatica.jpeg" alt="Kelmatica">
                        </div>
                        <div class="col-md-7">
                            <h3 class="mt-md-4 px-md-3 mb-2 py-2 bg-white font-weight-bold">
                                <?= e(t('projects.2.title')) ?>
                            </h3>
                            <div class="d-flex mb-3">
                                <small class="mr-2 text-muted"><i class="fa fa-calendar-alt"></i> 2026</small>
                                <small class="mr-2 text-muted"><i class="fa fa-folder"></i> <?= e(t('projects.category_frontend')) ?></small>
                                <small class="mr-2 text-muted"><i class="fa fa-comments"></i> <?= e(t('projects.stack_js')) ?></small>
                            </div>
                            <p>
                                <?= e(t('projects.2.desc')) ?>
                            </p>
                            <a class="btn btn-link p-0" href="https://galeria-kelmatica.vercel.app/" target="_blank" rel="noopener noreferrer">
                                <?= e(t('projects.view_project')) ?> <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Proyecto 3 -->
                    <div class="row blog-item px-3 pb-5 project-card" data-category="frontend">
                        <div class="col-md-5">
                            <img class="img-fluid mb-4 mb-md-0" src="img/drizzy.jpeg" alt="Drizzy">
                        </div>
                        <div class="col-md-7">
                            <h3 class="mt-md-4 px-md-3 mb-2 py-2 bg-white font-weight-bold">
                                <?= e(t('projects.3.title')) ?>
                            </h3>
                            <div class="d-flex mb-3">
                                <small class="mr-2 text-muted"><i class="fa fa-calendar-alt"></i> 2025</small>
                                <small class="mr-2 text-muted"><i class="fa fa-folder"></i> <?= e(t('projects.category_logic')) ?></small>
                                <small class="mr-2 text-muted"><i class="fa fa-comments"></i> <?= e(t('projects.stack_dom')) ?></small>
                            </div>
                            <p>
                                <?= e(t('projects.3.desc')) ?>
                            </p>
                            <a class="btn btn-link p-0" href="https://drizzy2-0.vercel.app/index.html" target="_blank" rel="noopener noreferrer">
                                <?= e(t('projects.view_project')) ?> <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Proyecto 4 -->
<div class="row blog-item px-3 pb-5 project-card" data-category="fullstack">
    <div class="col-md-5">
        <img class="img-fluid mb-4 mb-md-0" src="img/mambru.jpeg" alt="Mambrú - Café, Memoria, Territorio, Alma">
    </div>
    <div class="col-md-7">
        <h3 class="mt-md-4 px-md-3 mb-2 py-2 bg-white font-weight-bold">
            <?= e(t('projects.4.title')) ?>
        </h3>
        <div class="d-flex mb-3">
            <small class="mr-2 text-muted"><i class="fa fa-calendar-alt"></i> 2026</small>
            <small class="mr-2 text-muted"><i class="fa fa-folder"></i> <?= e(t('projects.category_fullstack')) ?></small>
            <small class="mr-2 text-muted"><i class="fa fa-comments"></i> <?= e(t('projects.stack_fullstack')) ?></small>
        </div>
        <p>
            <?= e(t('projects.4.desc')) ?>
        </p>
        <a class="btn btn-link p-0" href="https://github.com/Alianny273/CafeMambruProyecto" target="_blank" rel="noopener noreferrer">
            <?= e(t('projects.view_repo')) ?> <i class="fa fa-angle-right"></i>
        </a>
    </div>
</div>
                </div>
                <!-- Proyectos End -->

                <!-- Tecnologías Start -->
                <section class="tecnologias py-5" id="tecnologias">
                    <div class="container text-center">
                        <h2 class="mb-4 font-weight-bold"><?= e(t('index.tech_title')) ?></h2>

                        <div class="skills-container">
                            <div class="skill">Java</div>
                            <div class="skill">Spring Boot</div>
                            <div class="skill">PHP &amp; PDO</div>
                            <div class="skill">JavaScript</div>
                            <div class="skill">React</div>
                            <div class="skill">HTML</div>
                            <div class="skill">CSS</div>
                            <div class="skill">MySQL</div>
                            <div class="skill">SQL Server</div>
                            <div class="skill">Excel</div>
                            <div class="skill">Power BI</div>
                            <div class="skill">Python</div>
                        </div>
                    </div>
                </section>
                <!-- Tecnologías End -->

                <?php require __DIR__ . '/includes/footer.php'; ?>
            </div>
        </div>

        <a href="#" class="back-to-top" aria-label="<?= e(t('common.back_to_top')) ?>"><i class="fa fa-angle-double-up"></i></a>
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
        <script src="js/main.js"></script>
    </body>
</html>