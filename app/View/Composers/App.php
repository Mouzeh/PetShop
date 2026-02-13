<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with(): array
    {
        return [
            'siteName' => $this->siteName(),
            'hero' => $this->getHero(),
            'contact' => $this->getContact(),
            'social' => $this->getSocial(),
            'sections' => $this->getSections(),
            'hasSocial' => $this->getHasSocial(),
        ];
    }

    /**
     * Retrieve the site name.
     */
    protected function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }

    /**
     * Hero settings from Customizer
     */
    protected function getHero(): array
    {
        $imageId = get_theme_mod('hero_image');
        $videoId = get_theme_mod('hero_video');

        return [
            'title' => get_theme_mod('hero_title', 'Nutre como lo haría la naturaleza'),
            'subtitle' => get_theme_mod('hero_subtitle', 'Alimentos premium para perros y gatos con ingredientes naturales de la más alta calidad.'),
            'cta_text' => get_theme_mod('hero_cta_text', 'Explora nuestros alimentos'),
            'cta_url' => get_theme_mod('hero_cta_url', '/productos'),
            'media_type' => get_theme_mod('hero_media_type', 'image'),
            'image' => $imageId ? wp_get_attachment_image_url($imageId, 'full') : '',
            'video' => $videoId ? wp_get_attachment_url($videoId) : '',
            'overlay_opacity' => get_theme_mod('hero_overlay_opacity', 50),
        ];
    }

    /**
     * Contact information from Customizer
     */
    protected function getContact(): array
    {
        return [
            'phone' => get_theme_mod('contact_phone', ''),
            'email' => get_theme_mod('contact_email', ''),
            'address' => get_theme_mod('contact_address', ''),
        ];
    }

    /**
     * Social networks from Customizer
     */
    protected function getSocial(): array
    {
        return [
            'facebook' => get_theme_mod('social_facebook', ''),
            'instagram' => get_theme_mod('social_instagram', ''),
            'twitter' => get_theme_mod('social_twitter', ''),
            'youtube' => get_theme_mod('social_youtube', ''),
            'tiktok' => get_theme_mod('social_tiktok', ''),
            'whatsapp' => get_theme_mod('social_whatsapp', ''),
        ];
    }

    /**
     * Home sections content from Customizer
     */
    protected function getSections(): array
    {
        return [
            'dogs' => [
                'title' => get_theme_mod('section_dogs_title', 'Para Perros'),
                'description' => get_theme_mod('section_dogs_description', 'Nutrición biológicamente apropiada para cada etapa de vida.'),
            ],
            'cats' => [
                'title' => get_theme_mod('section_cats_title', 'Para Gatos'),
                'description' => get_theme_mod('section_cats_description', 'Alimentos premium que honran la naturaleza carnívora de tu gato.'),
            ],
        ];
    }

    /**
     * Check if social networks have any links
     */
    protected function getHasSocial(): bool
    {
        $social = $this->getSocial();
        return !empty(array_filter($social));
    }
}
