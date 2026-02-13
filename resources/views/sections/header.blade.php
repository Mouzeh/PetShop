<header class="header" id="header">
  {{-- Top Bar --}}
  <div class="header__topbar">
    <div class="header__container">
      <div class="header__brands">
        <span>Nuestras marcas</span>
      </div>
      <div class="header__actions">
        @if($contact['phone'])
          <a href="tel:{{ $contact['phone'] }}" class="header__link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            {{ $contact['phone'] }}
          </a>
        @endif
        <a href="/contacto" class="header__link">Contacto</a>
        <div class="header__country">
          <span>CL</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
        </div>
      </div>
    </div>
  </div>

  {{-- Main Navigation --}}
  <nav class="header__nav">
    <div class="header__container">
      {{-- Logo --}}
      <a href="{{ home_url('/') }}" class="header__logo">
        @if(has_custom_logo())
          {!! get_custom_logo() !!}
        @else
          <img src="{{ get_theme_file_uri('resources/images/mundomascota-logo.png') }}" alt="{{ $siteName }}">
        @endif
      </a>

      {{-- Menu Principal de WordPress --}}
      @if(has_nav_menu('primary_navigation'))
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'container' => false,
          'menu_class' => 'header__menu',
          'fallback_cb' => false,
          'depth' => 2,
        ]) !!}
      @else
        {{-- Fallback si no hay menú configurado --}}
        <ul class="header__menu">
          <li class="header__item">
            <a href="{{ home_url('/') }}" class="header__link">Inicio</a>
          </li>
          <li class="header__item">
            <a href="/tienda" class="header__link">Tienda</a>
          </li>
        </ul>
      @endif

      {{-- CTA --}}
      <a href="/tienda" class="header__cta">
        Dónde Comprar
      </a>

      {{-- Mobile Toggle --}}
      <button class="header__toggle" id="menuToggle" aria-label="Abrir menú">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  {{-- Mobile Menu --}}
  <div class="mobile-menu" id="mobileMenu">
    <button class="mobile-menu__close" id="menuClose" aria-label="Cerrar menú">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>

    <nav class="mobile-menu__nav">
      {{-- Menu de WordPress para móvil --}}
      @if(has_nav_menu('primary_navigation'))
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'container' => false,
          'menu_class' => 'mobile-menu__list',
          'fallback_cb' => false,
          'depth' => 2,
        ]) !!}
      @endif

      <div class="mobile-menu__links">
        <a href="/tienda" class="mobile-menu__cta">Dónde Comprar</a>
      </div>
    </nav>

    {{-- Social en mobile --}}
    @if($hasSocial)
      <div class="mobile-menu__social">
        @foreach($social as $network => $url)
          @if($url)
            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}">
              @if($network === 'facebook')
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
              @elseif($network === 'instagram')
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
              @elseif($network === 'whatsapp')
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
              @endif
            </a>
          @endif
        @endforeach
      </div>
    @endif
  </div>
</header>
