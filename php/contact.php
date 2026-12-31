<?php
declare(strict_types=1);

$contactoInfo = [
    ['icono' => 'fa fa-2x fa-map-marker-alt', 'titulo' => 'Ubicación', 'valor' => $perfil['ubicacion'], 'href' => null],
    ['icono' => 'fa fa-2x fa-phone-alt', 'titulo' => 'Teléfono', 'valor' => $perfil['telefono'], 'href' => 'tel:+573052329422'],
    ['icono' => 'far fa-2x fa-envelope', 'titulo' => 'Correo electrónico', 'valor' => $perfil['email'], 'href' => 'mailto:' . $perfil['email']],
];