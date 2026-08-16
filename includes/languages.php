<?php
// Configuración y detección de idioma
$lang = isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'en']) ? $_GET['lang'] : 'es';

// Diccionario completo de traducciones
$i18n = [
    'es' => [
        // Menú de navegación
        'nav_home'          => 'Inicio',
        'nav_tours'         => 'Tours',
        'nav_services'      => 'Servicios',
        'nav_about'         => 'Nosotros',
        'nav_contact'       => 'Contacto',

        // Sección Hero / Inicio
        'hero_badge'        => 'Turismo Bilingüe Premium · México',
        'hero_title'        => 'Descubre la <em>Magia</em> de México',
        'hero_desc'         => 'Recorridos Privados, Transporte Ejecutivo y Experiencias Auténticas con Asistencia Bilingüe.',
        'btn_explore'       => 'Explorar Tours',
        'btn_contact'       => 'Contáctanos',
        'btn_view_tour'     => 'Ver Tour',
        'tour_badge'        => 'Bilingüe',

        // Formulario y Contacto
        'form_title'        => '¿Listo para Explorar México?',
        'form_desc'         => 'Visita nuestras redes oficiales y pide tu viaje perfecto.',
        'form_send'         => 'Enviar Mensaje',

        // Sección de Servicios
        'services_subtitle' => 'LO QUE OFRECEMOS',
        'services_title'    => 'Servicios de Clase Mundial',
        'service_1_title'   => 'Transporte Turístico',
        'service_1_desc'    => 'Tours privados e itinerarios personalizados por los destinos más bellos de México.',
        'service_2_title'   => 'Transporte Ejecutivo',
        'service_2_desc'    => 'Traslados al aeropuerto y corporativos en vehículos premium con conductores profesionales.',
        'service_3_title'   => 'Asistencia Bilingüe',
        'service_3_desc'    => 'Atención completa en inglés y español para garantizar comunicación clara y comodidad total.',
        'service_4_title'   => 'Experiencias Personalizadas',
        'service_4_desc'    => 'Aventuras a la medida, diseñadas según tus intereses únicos, ritmo y estilo de viaje.'
    ],

    'en' => [
        // Navigation Menu
        'nav_home'          => 'Home',
        'nav_tours'         => 'Tours',
        'nav_services'      => 'Services',
        'nav_about'         => 'About Us',
        'nav_contact'       => 'Contact',

        // Hero Section / Home
        'hero_badge'        => 'Premium Bilingual Tourism · Mexico',
        'hero_title'        => 'Discover the <em>Magic</em> of Mexico',
        'hero_desc'         => 'Private Tours, Executive Transport, and Authentic Experiences with Bilingual Assistance.',
        'btn_explore'       => 'Explore Tours',
        'btn_contact'       => 'Contact Us',
        'btn_view_tour'     => 'View Tour',
        'tour_badge'        => 'Bilingual',

        // Form and Contact
        'form_title'        => 'Ready to Explore Mexico?',
        'form_desc'         => 'Visit our official social media channels and book your perfect trip.',
        'form_send'         => 'Send Message',

        // Services Section
        'services_subtitle' => 'WHAT WE OFFER',
        'services_title'    => 'World-Class Services',
        'service_1_title'   => 'Tourist Transportation',
        'service_1_desc'    => 'Private tours and custom itineraries through Mexico\'s most beautiful destinations.',
        'service_2_title'   => 'Executive Transportation',
        'service_2_desc'    => 'Airport transfers and corporate transport in premium vehicles with professional drivers.',
        'service_3_title'   => 'Bilingual Assistance',
        'service_3_desc'    => 'Full attention in English and Spanish to ensure clear communication and complete comfort.',
        'service_4_title'   => 'Custom Experiences',
        'service_4_desc'    => 'Tailor-made adventures designed around your unique interests, pace, and travel style.'
    ]
];

// Función Helper para obtener traducciones en el HTML
function __($key) {
    global $i18n, $lang;
    return $i18n[$lang][$key] ?? $key;
}