<?php

/**
 * Theme Customizer
 *
 * Sistema de personalización para que los clientes puedan
 * modificar colores, textos e imágenes desde WordPress.
 */

namespace App;

use WP_Customize_Manager;

/**
 * Registrar opciones del Customizer
 */
add_action('customize_register', function (WP_Customize_Manager $wp_customize) {

    // ===========================================
    // PANEL: Identidad de Marca
    // ===========================================
    $wp_customize->add_panel('petshop_brand', [
        'title' => __('Identidad de Marca', 'petshop'),
        'priority' => 30,
    ]);

    // -------------------------------------------
    // Sección: Colores
    // -------------------------------------------
    $wp_customize->add_section('petshop_colors', [
        'title' => __('Colores', 'petshop'),
        'panel' => 'petshop_brand',
        'priority' => 10,
    ]);

    // Color Primario
    $wp_customize->add_setting('color_primary', [
        'default' => '#E31E24',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control(new \WP_Customize_Color_Control($wp_customize, 'color_primary', [
        'label' => __('Color Primario', 'petshop'),
        'description' => __('Color principal de la marca (botones, acentos)', 'petshop'),
        'section' => 'petshop_colors',
    ]));

    // Color Secundario
    $wp_customize->add_setting('color_secondary', [
        'default' => '#1A1A1A',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control(new \WP_Customize_Color_Control($wp_customize, 'color_secondary', [
        'label' => __('Color Secundario', 'petshop'),
        'description' => __('Color para textos y fondos oscuros', 'petshop'),
        'section' => 'petshop_colors',
    ]));

    // Color Acento
    $wp_customize->add_setting('color_accent', [
        'default' => '#E67E22',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control(new \WP_Customize_Color_Control($wp_customize, 'color_accent', [
        'label' => __('Color de Acento', 'petshop'),
        'description' => __('Color secundario para destacados', 'petshop'),
        'section' => 'petshop_colors',
    ]));

    // -------------------------------------------
    // Sección: Tipografía
    // -------------------------------------------
    $wp_customize->add_section('petshop_typography', [
        'title' => __('Tipografía', 'petshop'),
        'panel' => 'petshop_brand',
        'priority' => 20,
    ]);

    $wp_customize->add_setting('font_family', [
        'default' => 'Inter',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('font_family', [
        'label' => __('Fuente Principal', 'petshop'),
        'section' => 'petshop_typography',
        'type' => 'select',
        'choices' => [
            'Inter' => 'Inter',
            'Poppins' => 'Poppins',
            'Montserrat' => 'Montserrat',
            'Open Sans' => 'Open Sans',
            'Roboto' => 'Roboto',
            'Lato' => 'Lato',
        ],
    ]);

    // ===========================================
    // PANEL: Hero / Página Principal
    // ===========================================
    $wp_customize->add_panel('petshop_hero', [
        'title' => __('Hero Principal', 'petshop'),
        'priority' => 40,
    ]);

    // -------------------------------------------
    // Sección: Contenido Hero
    // -------------------------------------------
    $wp_customize->add_section('petshop_hero_content', [
        'title' => __('Contenido', 'petshop'),
        'panel' => 'petshop_hero',
        'priority' => 10,
    ]);

    // Título Hero
    $wp_customize->add_setting('hero_title', [
        'default' => 'Nutre como lo haría la naturaleza',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('hero_title', [
        'label' => __('Título Principal', 'petshop'),
        'section' => 'petshop_hero_content',
        'type' => 'text',
    ]);

    // Subtítulo Hero
    $wp_customize->add_setting('hero_subtitle', [
        'default' => 'Alimentos premium para perros y gatos con ingredientes naturales de la más alta calidad.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('hero_subtitle', [
        'label' => __('Subtítulo', 'petshop'),
        'section' => 'petshop_hero_content',
        'type' => 'textarea',
    ]);

    // Texto del botón CTA
    $wp_customize->add_setting('hero_cta_text', [
        'default' => 'Explora nuestros alimentos',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('hero_cta_text', [
        'label' => __('Texto del Botón', 'petshop'),
        'section' => 'petshop_hero_content',
        'type' => 'text',
    ]);

    // URL del botón CTA
    $wp_customize->add_setting('hero_cta_url', [
        'default' => '/productos',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('hero_cta_url', [
        'label' => __('URL del Botón', 'petshop'),
        'section' => 'petshop_hero_content',
        'type' => 'url',
    ]);

    // -------------------------------------------
    // Sección: Media Hero
    // -------------------------------------------
    $wp_customize->add_section('petshop_hero_media', [
        'title' => __('Imagen/Video de Fondo', 'petshop'),
        'panel' => 'petshop_hero',
        'priority' => 20,
    ]);

    // Tipo de media
    $wp_customize->add_setting('hero_media_type', [
        'default' => 'image',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('hero_media_type', [
        'label' => __('Tipo de Fondo', 'petshop'),
        'section' => 'petshop_hero_media',
        'type' => 'select',
        'choices' => [
            'image' => __('Imagen', 'petshop'),
            'video' => __('Video', 'petshop'),
        ],
    ]);

    // Imagen de fondo
    $wp_customize->add_setting('hero_image', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control(new \WP_Customize_Media_Control($wp_customize, 'hero_image', [
        'label' => __('Imagen de Fondo', 'petshop'),
        'section' => 'petshop_hero_media',
        'mime_type' => 'image',
    ]));

    // Video de fondo
    $wp_customize->add_setting('hero_video', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control(new \WP_Customize_Media_Control($wp_customize, 'hero_video', [
        'label' => __('Video de Fondo (MP4)', 'petshop'),
        'description' => __('Se usará si seleccionas "Video" como tipo de fondo', 'petshop'),
        'section' => 'petshop_hero_media',
        'mime_type' => 'video',
    ]));

    // Overlay
    $wp_customize->add_setting('hero_overlay_opacity', [
        'default' => '50',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('hero_overlay_opacity', [
        'label' => __('Opacidad del Overlay (%)', 'petshop'),
        'section' => 'petshop_hero_media',
        'type' => 'range',
        'input_attrs' => [
            'min' => 0,
            'max' => 100,
            'step' => 5,
        ],
    ]);

    // ===========================================
    // PANEL: Contacto y Redes
    // ===========================================
    $wp_customize->add_panel('petshop_contact', [
        'title' => __('Contacto y Redes Sociales', 'petshop'),
        'priority' => 50,
    ]);

    // -------------------------------------------
    // Sección: Información de Contacto
    // -------------------------------------------
    $wp_customize->add_section('petshop_contact_info', [
        'title' => __('Información de Contacto', 'petshop'),
        'panel' => 'petshop_contact',
        'priority' => 10,
    ]);

    $wp_customize->add_setting('contact_phone', [
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_phone', [
        'label' => __('Teléfono', 'petshop'),
        'section' => 'petshop_contact_info',
        'type' => 'tel',
    ]);

    $wp_customize->add_setting('contact_email', [
        'default' => '',
        'sanitize_callback' => 'sanitize_email',
    ]);
    $wp_customize->add_control('contact_email', [
        'label' => __('Email', 'petshop'),
        'section' => 'petshop_contact_info',
        'type' => 'email',
    ]);

    $wp_customize->add_setting('contact_address', [
        'default' => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('contact_address', [
        'label' => __('Dirección', 'petshop'),
        'section' => 'petshop_contact_info',
        'type' => 'textarea',
    ]);

    // -------------------------------------------
    // Sección: Redes Sociales
    // -------------------------------------------
    $wp_customize->add_section('petshop_social', [
        'title' => __('Redes Sociales', 'petshop'),
        'panel' => 'petshop_contact',
        'priority' => 20,
    ]);

    $social_networks = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'twitter' => 'Twitter / X',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'whatsapp' => 'WhatsApp',
    ];

    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting("social_{$network}", [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control("social_{$network}", [
            'label' => $label,
            'section' => 'petshop_social',
            'type' => 'url',
        ]);
    }

    // ===========================================
    // Sección: Secciones de la Home
    // ===========================================
    $wp_customize->add_section('petshop_home_sections', [
        'title' => __('Secciones de Inicio', 'petshop'),
        'priority' => 45,
    ]);

    // Título sección Perros
    $wp_customize->add_setting('section_dogs_title', [
        'default' => 'Para Perros',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('section_dogs_title', [
        'label' => __('Título Sección Perros', 'petshop'),
        'section' => 'petshop_home_sections',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('section_dogs_description', [
        'default' => 'Nutrición biológicamente apropiada para cada etapa de vida.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('section_dogs_description', [
        'label' => __('Descripción Sección Perros', 'petshop'),
        'section' => 'petshop_home_sections',
        'type' => 'textarea',
    ]);

    // Título sección Gatos
    $wp_customize->add_setting('section_cats_title', [
        'default' => 'Para Gatos',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('section_cats_title', [
        'label' => __('Título Sección Gatos', 'petshop'),
        'section' => 'petshop_home_sections',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('section_cats_description', [
        'default' => 'Alimentos premium que honran la naturaleza carnívora de tu gato.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('section_cats_description', [
        'label' => __('Descripción Sección Gatos', 'petshop'),
        'section' => 'petshop_home_sections',
        'type' => 'textarea',
    ]);

    // ===========================================
    // PANEL: Página Nosotros
    // ===========================================
    $wp_customize->add_panel('petshop_about', [
        'title' => __('Página Nosotros', 'petshop'),
        'priority' => 60,
    ]);

    // -------------------------------------------
    // Sección: Hero Nosotros
    // -------------------------------------------
    $wp_customize->add_section('petshop_about_hero', [
        'title' => __('Hero', 'petshop'),
        'panel' => 'petshop_about',
        'priority' => 10,
    ]);

    $wp_customize->add_setting('about_hero_title', [
        'default' => 'Nuestra Historia',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('about_hero_title', [
        'label' => __('Título Hero', 'petshop'),
        'section' => 'petshop_about_hero',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('about_hero_subtitle', [
        'default' => 'Más de 10 años cuidando a tus mascotas con amor y dedicación',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('about_hero_subtitle', [
        'label' => __('Subtítulo Hero', 'petshop'),
        'section' => 'petshop_about_hero',
        'type' => 'textarea',
    ]);

    // -------------------------------------------
    // Sección: Quiénes Somos
    // -------------------------------------------
    $wp_customize->add_section('petshop_about_content', [
        'title' => __('Quiénes Somos', 'petshop'),
        'panel' => 'petshop_about',
        'priority' => 20,
    ]);

    $wp_customize->add_setting('about_image', [
        'default' => '',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control(new \WP_Customize_Media_Control($wp_customize, 'about_image', [
        'label' => __('Imagen Principal', 'petshop'),
        'section' => 'petshop_about_content',
        'mime_type' => 'image',
    ]));

    $wp_customize->add_setting('about_years', [
        'default' => '10',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('about_years', [
        'label' => __('Años de Experiencia', 'petshop'),
        'section' => 'petshop_about_content',
        'type' => 'number',
    ]);

    $wp_customize->add_setting('about_title', [
        'default' => 'Pasión por el bienestar animal',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('about_title', [
        'label' => __('Título Principal', 'petshop'),
        'section' => 'petshop_about_content',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('about_description', [
        'default' => 'Somos una empresa dedicada al cuidado y nutrición de mascotas. Nuestro compromiso es proporcionar productos de la más alta calidad para que tu compañero de vida tenga una alimentación saludable y balanceada.

Trabajamos con las mejores marcas del mercado y contamos con un equipo de expertos en nutrición animal que te asesorarán en todo momento.',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('about_description', [
        'label' => __('Descripción', 'petshop'),
        'section' => 'petshop_about_content',
        'type' => 'textarea',
    ]);

    // -------------------------------------------
    // Sección: Valores
    // -------------------------------------------
    $wp_customize->add_section('petshop_about_values', [
        'title' => __('Nuestros Valores', 'petshop'),
        'panel' => 'petshop_about',
        'priority' => 30,
    ]);

    $wp_customize->add_setting('values_title', [
        'default' => 'Lo que nos define',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('values_title', [
        'label' => __('Título Sección', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'text',
    ]);

    // Valor 1
    $wp_customize->add_setting('value1_title', [
        'default' => 'Amor Animal',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('value1_title', [
        'label' => __('Valor 1 - Título', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'text',
    ]);
    $wp_customize->add_setting('value1_text', [
        'default' => 'Cada mascota merece el mejor cuidado. Tratamos a todos los animales como si fueran nuestros.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('value1_text', [
        'label' => __('Valor 1 - Descripción', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'textarea',
    ]);

    // Valor 2
    $wp_customize->add_setting('value2_title', [
        'default' => 'Calidad Premium',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('value2_title', [
        'label' => __('Valor 2 - Título', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'text',
    ]);
    $wp_customize->add_setting('value2_text', [
        'default' => 'Solo trabajamos con marcas certificadas y productos de la más alta calidad nutricional.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('value2_text', [
        'label' => __('Valor 2 - Descripción', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'textarea',
    ]);

    // Valor 3
    $wp_customize->add_setting('value3_title', [
        'default' => 'Asesoría Experta',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('value3_title', [
        'label' => __('Valor 3 - Título', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'text',
    ]);
    $wp_customize->add_setting('value3_text', [
        'default' => 'Nuestro equipo está capacitado para brindarte la mejor orientación nutricional.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('value3_text', [
        'label' => __('Valor 3 - Descripción', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'textarea',
    ]);

    // Valor 4
    $wp_customize->add_setting('value4_title', [
        'default' => 'Envío Rápido',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('value4_title', [
        'label' => __('Valor 4 - Título', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'text',
    ]);
    $wp_customize->add_setting('value4_text', [
        'default' => 'Entregamos en tiempo récord para que tu mascota nunca se quede sin su alimento favorito.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('value4_text', [
        'label' => __('Valor 4 - Descripción', 'petshop'),
        'section' => 'petshop_about_values',
        'type' => 'textarea',
    ]);

    // -------------------------------------------
    // Sección: CTA Final
    // -------------------------------------------
    $wp_customize->add_section('petshop_about_cta', [
        'title' => __('Llamada a la Acción', 'petshop'),
        'panel' => 'petshop_about',
        'priority' => 50,
    ]);

    $wp_customize->add_setting('about_cta_title', [
        'default' => '¿Listo para conocernos?',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('about_cta_title', [
        'label' => __('Título CTA', 'petshop'),
        'section' => 'petshop_about_cta',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('about_cta_text', [
        'default' => 'Visita nuestra tienda y descubre todo lo que tenemos para tu mascota',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('about_cta_text', [
        'label' => __('Texto CTA', 'petshop'),
        'section' => 'petshop_about_cta',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('about_cta_button', [
        'default' => 'Visítanos',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('about_cta_button', [
        'label' => __('Texto Botón', 'petshop'),
        'section' => 'petshop_about_cta',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('about_cta_url', [
        'default' => '/contacto',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('about_cta_url', [
        'label' => __('URL del Botón', 'petshop'),
        'section' => 'petshop_about_cta',
        'type' => 'url',
    ]);

    // ===========================================
    // PANEL: Página Contacto
    // ===========================================
    $wp_customize->add_panel('petshop_contact_page', [
        'title' => __('Página Contacto', 'petshop'),
        'priority' => 65,
    ]);

    // -------------------------------------------
    // Sección: Hero Contacto
    // -------------------------------------------
    $wp_customize->add_section('petshop_contact_hero', [
        'title' => __('Hero', 'petshop'),
        'panel' => 'petshop_contact_page',
        'priority' => 10,
    ]);

    $wp_customize->add_setting('contact_hero_title', [
        'default' => 'Contáctanos',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_hero_title', [
        'label' => __('Título Hero', 'petshop'),
        'section' => 'petshop_contact_hero',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('contact_hero_subtitle', [
        'default' => 'Estamos listos para ayudarte con cualquier consulta',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('contact_hero_subtitle', [
        'label' => __('Subtítulo Hero', 'petshop'),
        'section' => 'petshop_contact_hero',
        'type' => 'textarea',
    ]);

    // -------------------------------------------
    // Sección: Contenido Contacto
    // -------------------------------------------
    $wp_customize->add_section('petshop_contact_content', [
        'title' => __('Información', 'petshop'),
        'panel' => 'petshop_contact_page',
        'priority' => 20,
    ]);

    $wp_customize->add_setting('contact_info_title', [
        'default' => 'Hablemos',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_info_title', [
        'label' => __('Título Sección', 'petshop'),
        'section' => 'petshop_contact_content',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('contact_info_text', [
        'default' => 'Estamos disponibles para atenderte y resolver todas tus dudas sobre nutrición y cuidado de mascotas.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('contact_info_text', [
        'label' => __('Texto Informativo', 'petshop'),
        'section' => 'petshop_contact_content',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('contact_schedule', [
        'default' => 'Lun - Sáb: 9:00 - 19:00',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('contact_schedule', [
        'label' => __('Horario de Atención', 'petshop'),
        'section' => 'petshop_contact_content',
        'type' => 'text',
    ]);
});

/**
 * Inyectar CSS personalizado en el frontend
 */
add_action('wp_head', function () {
    $primary = get_theme_mod('color_primary', '#E31E24');
    $secondary = get_theme_mod('color_secondary', '#1A1A1A');
    $accent = get_theme_mod('color_accent', '#E67E22');
    $font = get_theme_mod('font_family', 'Inter');

    ?>
    <style id="petshop-custom-properties">
        :root {
            --color-primary: <?php echo esc_attr($primary); ?>;
            --color-primary-dark: <?php echo esc_attr(adjustBrightness($primary, -20)); ?>;
            --color-primary-light: <?php echo esc_attr(adjustBrightness($primary, 20)); ?>;
            --color-secondary: <?php echo esc_attr($secondary); ?>;
            --color-accent: <?php echo esc_attr($accent); ?>;
            --font-family: '<?php echo esc_attr($font); ?>', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
    </style>
    <?php
}, 100);

/**
 * Cargar Google Font seleccionada
 */
add_action('wp_enqueue_scripts', function () {
    $font = get_theme_mod('font_family', 'Inter');
    $font_slug = str_replace(' ', '+', $font);

    wp_enqueue_style(
        'petshop-google-font',
        "https://fonts.googleapis.com/css2?family={$font_slug}:wght@300;400;500;600;700;800&display=swap",
        [],
        null
    );
});

/**
 * Script para preview en tiempo real del Customizer
 */
add_action('customize_preview_init', function () {
    wp_enqueue_script(
        'petshop-customizer-preview',
        get_theme_file_uri('resources/scripts/customizer-preview.js'),
        ['customize-preview', 'jquery'],
        '1.0.0',
        true
    );
});

/**
 * Función helper para ajustar brillo de colores
 */
function adjustBrightness($hex, $percent) {
    $hex = ltrim($hex, '#');

    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    $r = max(0, min(255, $r + ($r * $percent / 100)));
    $g = max(0, min(255, $g + ($g * $percent / 100)));
    $b = max(0, min(255, $b + ($b * $percent / 100)));

    return sprintf('#%02x%02x%02x', $r, $g, $b);
}
