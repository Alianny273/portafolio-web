<?php
declare(strict_types=1);

if (function_exists('currentLang') && isset($projectRoot)) {
    $lang = currentLang((string) $projectRoot);
} else {
    $lang = $lang ?? ($_SESSION['lang'] ?? ($_COOKIE['site_lang'] ?? 'es'));
    $lang = in_array($lang, ['es', 'en'], true) ? $lang : 'es';
}

$datosTecnologias = [
    'es' => [
        'categorias' => [
            [
                'id'      => 'backend',
                'titulo'  => 'Backend y APIs',
                'icono'   => 'fas fa-server',
                'resumen' => 'Lógica de negocio, endpoints REST, persistencia y control de acceso.',
                'items'   => [
                    ['nombre' => 'PHP 8 (PDO)', 'nivel' => 'Práctica', 'uso' => 'Sistemas internos, formularios con CSRF, sesiones y consultas preparadas.'],
                    ['nombre' => 'Java + Spring Boot', 'nivel' => 'Proyectos', 'uso' => 'APIs REST con JPA/Hibernate, DTOs y MapStruct.'],
                    ['nombre' => 'Java (JDBC / DAO)', 'nivel' => 'Intermedio', 'uso' => 'Arquitectura por capas y gestión de roles en aplicaciones de escritorio/web.'],
                ],
            ],
            [
                'id'      => 'frontend',
                'titulo'  => 'Frontend e Interfaz',
                'icono'   => 'fas fa-code',
                'resumen' => 'Componentes interactivos, maquetación responsive y consumo de servicios.',
                'items'   => [
                    ['nombre' => 'JavaScript (ES6+)', 'nivel' => 'Intermedio', 'uso' => 'Manipulación del DOM, eventos, validaciones, filtros y consumo de APIs.'],
                    ['nombre' => 'React.js', 'nivel' => 'En crecimiento', 'uso' => 'SPAs con Vite, rutas, peticiones HTTP y formularios.'],
                    ['nombre' => 'HTML5, CSS3, Bootstrap y Tailwind', 'nivel' => 'Intermedio', 'uso' => 'Interfaces limpias, grillas adaptables y estilos consistentes.'],
                ],
            ],
            [
                'id'      => 'db',
                'titulo'  => 'Bases de Datos y SQL',
                'icono'   => 'fas fa-database',
                'resumen' => 'Diseño relacional, integridad referencial y consultas listas para producción.',
                'items'   => [
                    ['nombre' => 'MySQL', 'nivel' => 'Aplicado', 'uso' => 'Modelado de tablas, relaciones y consultas compatibles con modos estrictos.'],
                    ['nombre' => 'SQL Server', 'nivel' => 'Intermedio', 'uso' => 'Consultas, reportes y soporte a aplicaciones empresariales/académicas.'],
                ],
            ],
            [
                'id'      => 'bi',
                'titulo'  => 'Analítica y BI',
                'icono'   => 'fas fa-chart-bar',
                'resumen' => 'Limpieza de datos, cruces operativos y tableros para seguimiento de KPIs.',
                'items'   => [
                    ['nombre' => 'Excel', 'nivel' => 'Aplicado', 'uso' => 'Limpieza de datos, tablas dinámicas, cruces y preparación de CSV para cargas/reportes.'],
                    ['nombre' => 'Power BI', 'nivel' => 'Aplicado', 'uso' => 'Tableros interactivos y visualización de KPIs a partir de datos estructurados.'],
                    ['nombre' => 'Python (pandas, pytest)', 'nivel' => 'Proyectos', 'uso' => 'Procesamiento de CSV, resúmenes, gráficos y pruebas unitarias.'],
                ],
            ],
            [
                'id'      => 'tools',
                'titulo'  => 'Flujos, DevOps y Seguridad',
                'icono'   => 'fas fa-shield-alt',
                'resumen' => 'Control de versiones, flujos operativos y hábitos para prevenir fallos.',
                'items'   => [
                    ['nombre' => 'Git / GitHub / GitLab', 'nivel' => 'Diario', 'uso' => 'Control de versiones, ramas y entrega de repositorios.'],
                    ['nombre' => 'Seguridad y Configuración', 'nivel' => 'Aplicado', 'uso' => 'Variables de entorno (.env), CORS, tokens CSRF y manejo de errores.'],
                    ['nombre' => 'Wolkvox Studio', 'nivel' => 'Práctica', 'uso' => 'Diseño y soporte de flujos operativos.'],
                ],
            ],
        ],
        'buenasPracticas' => [
            'Consultas parametrizadas (PDO / JPA) para reducir riesgo de inyección SQL.',
            'Validación tanto en cliente (UX) como en servidor (integridad y seguridad).',
            'Separación progresiva de configuración, vistas y lógica de acceso a datos.',
            'Documentación clara de endpoints, variables de entorno y pasos de despliegue.',
        ],
    ],
    'en' => [
        'categorias' => [
            [
                'id'      => 'backend',
                'titulo'  => 'Backend & APIs',
                'icono'   => 'fas fa-server',
                'resumen' => 'Business logic, REST endpoints, persistence, and access control.',
                'items'   => [
                    ['nombre' => 'PHP 8 (PDO)', 'nivel' => 'Internship', 'uso' => 'Internal systems, CSRF-protected forms, sessions, and prepared statements.'],
                    ['nombre' => 'Java + Spring Boot', 'nivel' => 'Projects', 'uso' => 'REST APIs with JPA/Hibernate, DTOs, and MapStruct.'],
                    ['nombre' => 'Java (JDBC / DAO)', 'nivel' => 'Intermediate', 'uso' => 'Layered architecture and role management in desktop/web apps.'],
                ],
            ],
            [
                'id'      => 'frontend',
                'titulo'  => 'Frontend & UI',
                'icono'   => 'fas fa-code',
                'resumen' => 'Interactive components, responsive layouts, and API integration.',
                'items'   => [
                    ['nombre' => 'JavaScript (ES6+)', 'nivel' => 'Intermediate', 'uso' => 'DOM manipulation, events, validation, filtering, and API calls.'],
                    ['nombre' => 'React.js', 'nivel' => 'Growing', 'uso' => 'SPAs with Vite, routing, HTTP requests, and forms.'],
                    ['nombre' => 'HTML5, CSS3, Bootstrap & Tailwind', 'nivel' => 'Intermediate', 'uso' => 'Clean interfaces, adaptive grids, and consistent styling.'],
                ],
            ],
            [
                'id'      => 'db',
                'titulo'  => 'Databases & SQL',
                'icono'   => 'fas fa-database',
                'resumen' => 'Relational modeling, referential integrity, and production-ready queries.',
                'items'   => [
                    ['nombre' => 'MySQL', 'nivel' => 'Applied', 'uso' => 'Table modeling, relationships, and queries compliant with strict SQL modes.'],
                    ['nombre' => 'SQL Server', 'nivel' => 'Intermediate', 'uso' => 'Queries, reporting, and support for business/academic apps.'],
                ],
            ],
            [
                'id'      => 'bi',
                'titulo'  => 'Analytics & BI',
                'icono'   => 'fas fa-chart-bar',
                'resumen' => 'Data cleanup, lookups, and dashboards for KPI tracking.',
                'items'   => [
                    ['nombre' => 'Excel', 'nivel' => 'Applied', 'uso' => 'Data cleaning, pivot tables, lookups, and CSV prep for imports/exports.'],
                    ['nombre' => 'Power BI', 'nivel' => 'Applied', 'uso' => 'Interactive dashboards and KPI visualization from structured datasets.'],
                    ['nombre' => 'Python (pandas, pytest)', 'nivel' => 'Projects', 'uso' => 'CSV cleanup, summaries, charts, and unit tests.'],
                ],
            ],
            [
                'id'      => 'tools',
                'titulo'  => 'Workflows, DevOps & Security',
                'icono'   => 'fas fa-shield-alt',
                'resumen' => 'Version control, operational flows, and habits to prevent common failures.',
                'items'   => [
                    ['nombre' => 'Git / GitHub / GitLab', 'nivel' => 'Daily', 'uso' => 'Version control, branching, and repository delivery.'],
                    ['nombre' => 'Security & Configuration', 'nivel' => 'Applied', 'uso' => 'Environment variables (.env), CORS, CSRF tokens, and error handling.'],
                    ['nombre' => 'Wolkvox Studio', 'nivel' => 'Practice', 'uso' => 'Design and support of operational flows.'],
                ],
            ],
        ],
        'buenasPracticas' => [
            'Parameterized queries (PDO / JPA) to reduce SQL injection risk.',
            'Validation on both client (UX) and server (integrity and security).',
            'Progressive separation of configuration, views, and data access logic.',
            'Clear documentation of endpoints, environment variables, and deployment steps.',
        ],
    ],
];

$categorias = $datosTecnologias[$lang]['categorias'];
$buenasPracticas = $datosTecnologias[$lang]['buenasPracticas'];