<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Map custom page templates to Blade views.
 */
add_filter('sage/template', function (array $templates) {
    if (is_page_template('template-perros.php')) {
        array_unshift($templates, 'template-perros');
    }
    if (is_page_template('template-gatos.php')) {
        array_unshift($templates, 'template-gatos');
    }
    return $templates;
});
