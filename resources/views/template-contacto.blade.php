{{--
  Template Name: Contacto
--}}

@extends('layouts.app')

@section('content')
  {{-- Hero Contacto --}}
  <section class="page-hero page-hero--contact">
    <div class="page-hero__overlay"></div>
    <div class="page-hero__content">
      <span class="page-hero__label">Estamos aquí</span>
      <h1 class="page-hero__title">{{ get_theme_mod('contact_hero_title', 'Contáctanos') }}</h1>
      <p class="page-hero__subtitle">{{ get_theme_mod('contact_hero_subtitle', 'Estamos listos para ayudarte con cualquier consulta') }}</p>
    </div>
  </section>

  {{-- Contenido Principal --}}
  <section class="contact-section">
    <div class="container">
      <div class="contact-section__grid">
        {{-- Información de Contacto --}}
        <div class="contact-info">
          <span class="contact-info__label">Información</span>
          <h2 class="contact-info__title">{{ get_theme_mod('contact_info_title', 'Hablemos') }}</h2>
          <p class="contact-info__text">{{ get_theme_mod('contact_info_text', 'Estamos disponibles para atenderte y resolver todas tus dudas sobre nutrición y cuidado de mascotas.') }}</p>

          <div class="contact-info__items">
            @if($contact['phone'])
              <a href="tel:{{ $contact['phone'] }}" class="contact-info__item">
                <div class="contact-info__icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                  </svg>
                </div>
                <div class="contact-info__details">
                  <span class="contact-info__item-label">Teléfono</span>
                  <span class="contact-info__item-value">{{ $contact['phone'] }}</span>
                </div>
              </a>
            @endif

            @if($contact['email'])
              <a href="mailto:{{ $contact['email'] }}" class="contact-info__item">
                <div class="contact-info__icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                  </svg>
                </div>
                <div class="contact-info__details">
                  <span class="contact-info__item-label">Email</span>
                  <span class="contact-info__item-value">{{ $contact['email'] }}</span>
                </div>
              </a>
            @endif

            @if($contact['address'])
              <div class="contact-info__item">
                <div class="contact-info__icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                  </svg>
                </div>
                <div class="contact-info__details">
                  <span class="contact-info__item-label">Dirección</span>
                  <span class="contact-info__item-value">{{ $contact['address'] }}</span>
                </div>
              </div>
            @endif

            <div class="contact-info__item">
              <div class="contact-info__icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"/>
                  <polyline points="12 6 12 12 16 14"/>
                </svg>
              </div>
              <div class="contact-info__details">
                <span class="contact-info__item-label">Horario</span>
                <span class="contact-info__item-value">{{ get_theme_mod('contact_schedule', 'Lun - Sáb: 9:00 - 19:00') }}</span>
              </div>
            </div>
          </div>

          {{-- Redes Sociales --}}
          @if($hasSocial)
            <div class="contact-info__social">
              <span class="contact-info__social-label">Síguenos</span>
              <div class="contact-info__social-links">
                @foreach($social as $network => $url)
                  @if($url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="contact-info__social-link" aria-label="{{ ucfirst($network) }}">
                      @if($network === 'facebook')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                      @elseif($network === 'instagram')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                      @elseif($network === 'whatsapp')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                      @elseif($network === 'twitter')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                      @elseif($network === 'youtube')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                      @elseif($network === 'tiktok')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                      @endif
                    </a>
                  @endif
                @endforeach
              </div>
            </div>
          @endif
        </div>

        {{-- Formulario de Contacto --}}
        <div class="contact-form-wrapper">
          <div class="contact-form">
            <h3 class="contact-form__title">Envíanos un mensaje</h3>
            <p class="contact-form__subtitle">Completa el formulario y te responderemos pronto</p>

            <form action="#" method="POST" class="contact-form__form" id="contactForm">
              <div class="contact-form__row">
                <div class="contact-form__group">
                  <label for="name" class="contact-form__label">Nombre completo</label>
                  <input type="text" id="name" name="name" class="contact-form__input" placeholder="Tu nombre" required>
                </div>
                <div class="contact-form__group">
                  <label for="email" class="contact-form__label">Correo electrónico</label>
                  <input type="email" id="email" name="email" class="contact-form__input" placeholder="tu@email.com" required>
                </div>
              </div>

              <div class="contact-form__group">
                <label for="phone" class="contact-form__label">Teléfono (opcional)</label>
                <input type="tel" id="phone" name="phone" class="contact-form__input" placeholder="+56 9 1234 5678">
              </div>

              <div class="contact-form__group">
                <label for="subject" class="contact-form__label">Asunto</label>
                <select id="subject" name="subject" class="contact-form__input contact-form__select">
                  <option value="">Selecciona una opción</option>
                  <option value="consulta">Consulta general</option>
                  <option value="producto">Información de productos</option>
                  <option value="pedido">Estado de mi pedido</option>
                  <option value="asesoria">Asesoría nutricional</option>
                  <option value="otro">Otro</option>
                </select>
              </div>

              <div class="contact-form__group">
                <label for="message" class="contact-form__label">Mensaje</label>
                <textarea id="message" name="message" class="contact-form__input contact-form__textarea" placeholder="¿En qué podemos ayudarte?" rows="5" required></textarea>
              </div>

              <button type="submit" class="contact-form__submit">
                Enviar mensaje
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="22" y1="2" x2="11" y2="13"/>
                  <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Mapa --}}
  <section class="map-section">
    <div class="map-section__container">
      <div class="map-section__info">
        <h3 class="map-section__title">Visítanos</h3>
        <p class="map-section__address">{{ $contact['address'] ?: 'Configura tu dirección en el Customizer' }}</p>
        <a href="https://maps.google.com/?q={{ urlencode($contact['address'] ?: 'Santiago, Chile') }}" target="_blank" class="map-section__link">
          Cómo llegar
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            <polyline points="15 3 21 3 21 9"/>
            <line x1="10" y1="14" x2="21" y2="3"/>
          </svg>
        </a>
      </div>
      <div class="map-section__map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3329.0!2d-70.6!3d-33.4!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzPCsDI0JzAwLjAiUyA3MMKwMzYnMDAuMCJX!5e0!3m2!1ses!2scl!4v1234567890"
          width="100%"
          height="400"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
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
@endsection
