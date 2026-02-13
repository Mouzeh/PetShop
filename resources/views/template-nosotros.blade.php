{{--
  Template Name: Nosotros
--}}

@extends('layouts.app')

@section('content')
  {{-- Hero Nosotros --}}
  <section class="page-hero page-hero--about">
    <div class="page-hero__overlay"></div>
    <div class="page-hero__content">
      <span class="page-hero__label">Conócenos</span>
      <h1 class="page-hero__title">{{ get_theme_mod('about_hero_title', 'Nuestra Historia') }}</h1>
      <p class="page-hero__subtitle">{{ get_theme_mod('about_hero_subtitle', 'Más de 10 años cuidando a tus mascotas con amor y dedicación') }}</p>
    </div>
  </section>

  {{-- Quiénes Somos --}}
  <section class="about-section">
    <div class="container">
      <div class="about-section__grid">
        <div class="about-section__image">
          @php
            $aboutImage = get_theme_mod('about_image');
          @endphp
          @if($aboutImage)
            <img src="{{ wp_get_attachment_image_url($aboutImage, 'large') }}" alt="Sobre nosotros">
          @else
            <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=600&h=700&fit=crop" alt="Mascotas felices">
          @endif
          <div class="about-section__badge">
            <span class="about-section__badge-number">{{ get_theme_mod('about_years', '10') }}</span>
            <span class="about-section__badge-text">años de<br>experiencia</span>
          </div>
        </div>
        <div class="about-section__content">
          <span class="about-section__label">¿Quiénes Somos?</span>
          <h2 class="about-section__title">{{ get_theme_mod('about_title', 'Pasión por el bienestar animal') }}</h2>
          <div class="about-section__text">
            {!! wpautop(get_theme_mod('about_description', 'Somos una empresa dedicada al cuidado y nutrición de mascotas. Nuestro compromiso es proporcionar productos de la más alta calidad para que tu compañero de vida tenga una alimentación saludable y balanceada.

Trabajamos con las mejores marcas del mercado y contamos con un equipo de expertos en nutrición animal que te asesorarán en todo momento.')) !!}
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Valores --}}
  <section class="values-section">
    <div class="container">
      <div class="values-section__header">
        <span class="values-section__label">Nuestros Pilares</span>
        <h2 class="values-section__title">{{ get_theme_mod('values_title', 'Lo que nos define') }}</h2>
      </div>
      <div class="values-section__grid">
        <div class="value-card">
          <div class="value-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
          </div>
          <h3 class="value-card__title">{{ get_theme_mod('value1_title', 'Amor Animal') }}</h3>
          <p class="value-card__text">{{ get_theme_mod('value1_text', 'Cada mascota merece el mejor cuidado. Tratamos a todos los animales como si fueran nuestros.') }}</p>
        </div>
        <div class="value-card">
          <div class="value-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              <path d="M9 12l2 2 4-4"/>
            </svg>
          </div>
          <h3 class="value-card__title">{{ get_theme_mod('value2_title', 'Calidad Premium') }}</h3>
          <p class="value-card__text">{{ get_theme_mod('value2_text', 'Solo trabajamos con marcas certificadas y productos de la más alta calidad nutricional.') }}</p>
        </div>
        <div class="value-card">
          <div class="value-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
          </div>
          <h3 class="value-card__title">{{ get_theme_mod('value3_title', 'Asesoría Experta') }}</h3>
          <p class="value-card__text">{{ get_theme_mod('value3_text', 'Nuestro equipo está capacitado para brindarte la mejor orientación nutricional.') }}</p>
        </div>
        <div class="value-card">
          <div class="value-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="1" y="3" width="15" height="13"/>
              <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
              <circle cx="5.5" cy="18.5" r="2.5"/>
              <circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
          </div>
          <h3 class="value-card__title">{{ get_theme_mod('value4_title', 'Envío Rápido') }}</h3>
          <p class="value-card__text">{{ get_theme_mod('value4_text', 'Entregamos en tiempo récord para que tu mascota nunca se quede sin su alimento favorito.') }}</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Equipo --}}
  <section class="team-section">
    <div class="container">
      <div class="team-section__header">
        <span class="team-section__label">El Equipo</span>
        <h2 class="team-section__title">{{ get_theme_mod('team_title', 'Personas apasionadas') }}</h2>
      </div>
      <div class="team-section__grid">
        <div class="team-card">
          <div class="team-card__image">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=300&h=300&fit=crop" alt="Miembro del equipo">
          </div>
          <h3 class="team-card__name">Juan Pérez</h3>
          <p class="team-card__role">Director General</p>
        </div>
        <div class="team-card">
          <div class="team-card__image">
            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300&h=300&fit=crop" alt="Miembro del equipo">
          </div>
          <h3 class="team-card__name">María González</h3>
          <p class="team-card__role">Nutricionista Animal</p>
        </div>
        <div class="team-card">
          <div class="team-card__image">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300&h=300&fit=crop" alt="Miembro del equipo">
          </div>
          <h3 class="team-card__name">Carlos Rodríguez</h3>
          <p class="team-card__role">Atención al Cliente</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Banner de muestra --}}
  <section class="sample-banner">
    <div class="container">
      <div class="sample-banner__content">
        <div class="sample-banner__icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,13 2,6"/>
          </svg>
        </div>
        <div class="sample-banner__text">
          <span class="sample-banner__label">Página de Muestra</span>
          <h3 class="sample-banner__title">¿Te gusta este diseño?</h3>
          <p class="sample-banner__description">Esta es una página de demostración. Puedo crear una igual o personalizada para tu negocio.</p>
        </div>
        <div class="sample-banner__action">
          <a href="mailto:rudyedgardo1997@gmail.com?subject=Solicitud de página web" class="sample-banner__btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            Contáctame
          </a>
          <span class="sample-banner__email">rudyedgardo1997@gmail.com</span>
        </div>
      </div>
    </div>
  </section>

  {{-- CTA Final --}}
  <section class="cta-section">
    <div class="container">
      <div class="cta-section__content">
        <h2 class="cta-section__title">{{ get_theme_mod('about_cta_title', '¿Listo para conocernos?') }}</h2>
        <p class="cta-section__text">{{ get_theme_mod('about_cta_text', 'Visita nuestra tienda y descubre todo lo que tenemos para tu mascota') }}</p>
        <a href="{{ get_theme_mod('about_cta_url', '/contacto') }}" class="cta-section__btn">
          {{ get_theme_mod('about_cta_button', 'Visítanos') }}
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </section>
@endsection
