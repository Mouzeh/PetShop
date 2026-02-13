/**
 * Customizer Preview Script
 *
 * Actualiza los estilos en tiempo real cuando se
 * modifican opciones en el Customizer de WordPress.
 */

(function ($) {
  'use strict';

  // Helper para actualizar CSS custom property
  function updateCssVariable(property, value) {
    document.documentElement.style.setProperty(property, value);
  }

  // Helper para ajustar brillo de color
  function adjustBrightness(hex, percent) {
    hex = hex.replace('#', '');
    const r = Math.max(0, Math.min(255, parseInt(hex.substring(0, 2), 16) + (parseInt(hex.substring(0, 2), 16) * percent / 100)));
    const g = Math.max(0, Math.min(255, parseInt(hex.substring(2, 4), 16) + (parseInt(hex.substring(2, 4), 16) * percent / 100)));
    const b = Math.max(0, Math.min(255, parseInt(hex.substring(4, 6), 16) + (parseInt(hex.substring(4, 6), 16) * percent / 100)));
    return '#' + Math.round(r).toString(16).padStart(2, '0') + Math.round(g).toString(16).padStart(2, '0') + Math.round(b).toString(16).padStart(2, '0');
  }

  // ===========================================
  // COLORES
  // ===========================================

  wp.customize('color_primary', function (value) {
    value.bind(function (newVal) {
      updateCssVariable('--color-primary', newVal);
      updateCssVariable('--color-primary-dark', adjustBrightness(newVal, -20));
      updateCssVariable('--color-primary-light', adjustBrightness(newVal, 20));
    });
  });

  wp.customize('color_secondary', function (value) {
    value.bind(function (newVal) {
      updateCssVariable('--color-secondary', newVal);
    });
  });

  wp.customize('color_accent', function (value) {
    value.bind(function (newVal) {
      updateCssVariable('--color-accent', newVal);
    });
  });

  // ===========================================
  // HERO
  // ===========================================

  wp.customize('hero_title', function (value) {
    value.bind(function (newVal) {
      $('.hero__title').text(newVal);
    });
  });

  wp.customize('hero_subtitle', function (value) {
    value.bind(function (newVal) {
      $('.hero__subtitle').text(newVal);
    });
  });

  wp.customize('hero_cta_text', function (value) {
    value.bind(function (newVal) {
      $('.hero__cta').text(newVal);
    });
  });

  // ===========================================
  // SECCIONES
  // ===========================================

  wp.customize('section_dogs_title', function (value) {
    value.bind(function (newVal) {
      $('.section-dogs .section__title').text(newVal);
    });
  });

  wp.customize('section_dogs_description', function (value) {
    value.bind(function (newVal) {
      $('.section-dogs .section__description').text(newVal);
    });
  });

  wp.customize('section_cats_title', function (value) {
    value.bind(function (newVal) {
      $('.section-cats .section__title').text(newVal);
    });
  });

  wp.customize('section_cats_description', function (value) {
    value.bind(function (newVal) {
      $('.section-cats .section__description').text(newVal);
    });
  });

})(jQuery);
