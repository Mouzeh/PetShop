@extends('layouts.app')

@section('content')
  {{-- Hero Section - Estilo Orijen --}}
  <section class="hero" @if($hero['media_type'] === 'image' && $hero['image']) style="--hero-image: url('{{ $hero['image'] }}')" @endif>
    {{-- Video de fondo (si está configurado) --}}
    @if($hero['media_type'] === 'video' && $hero['video'])
      <video class="hero__video" autoplay muted loop playsinline>
        <source src="{{ $hero['video'] }}" type="video/mp4">
      </video>
    @endif

    {{-- Overlay con opacidad dinámica --}}
    <div class="hero__overlay" style="--overlay-opacity: {{ $hero['overlay_opacity'] / 100 }}"></div>

    {{-- Contenido --}}
    <div class="hero__content">
      <h1 class="hero__title">{{ $hero['title'] }}</h1>
      <p class="hero__subtitle">{{ $hero['subtitle'] }}</p>
      <a href="{{ $hero['cta_url'] }}" class="hero__cta">
        {{ $hero['cta_text'] }}
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
      </a>
    </div>

    {{-- Scroll indicator --}}
    <div class="hero__scroll">
      <span>Descubre más</span>
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 5v14M5 12l7 7 7-7"/>
      </svg>
    </div>
  </section>

  {{-- Barra de Pilares - Estilo Orijen --}}
  <section class="pillars-bar">
    <div class="pillars-bar__container">
      {{-- Pilar 1: Accesorios --}}
      <a href="/accesorios" class="pillars-bar__item">
        <div class="pillars-bar__icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
        </div>
        <div class="pillars-bar__content">
          <h3 class="pillars-bar__title">Accesorios</h3>
          <p class="pillars-bar__text">Todo para tu mascota</p>
          <span class="pillars-bar__cta">Más información <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
        </div>
      </a>

      {{-- Pilar 2: Nuestra Sucursal --}}
      <a href="/sucursal" class="pillars-bar__item">
        <div class="pillars-bar__badge">
          <span class="pillars-bar__badge-text">VISÍTANOS</span>
          <span class="pillars-bar__badge-sub">EN TIENDA</span>
        </div>
        <div class="pillars-bar__content">
          <h3 class="pillars-bar__title pillars-bar__title--large">NUESTRA SUCURSAL</h3>
          <span class="pillars-bar__cta">Conoce más <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
        </div>
      </a>

      {{-- Pilar 3: Calidad Garantizada --}}
      <a href="/nosotros" class="pillars-bar__item">
        <div class="pillars-bar__icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <path d="M9 12l2 2 4-4"/>
          </svg>
        </div>
        <div class="pillars-bar__content">
          <h3 class="pillars-bar__title">Calidad Garantizada</h3>
          <p class="pillars-bar__text">Nuestra historia</p>
          <span class="pillars-bar__cta">Nosotros <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
        </div>
      </a>
    </div>
  </section>

  {{-- Product Slider - Cats --}}
  <section class="product-slider">
    <div class="product-slider__container">
      <div class="product-slider__content">
        <h2 class="product-slider__title">NUTRE SU<br>INSTINTO FELINO</h2>
        <a href="/gatos" class="product-slider__btn">MÁS INFORMACIÓN</a>
      </div>
      <div class="product-slider__images">
        <img
          src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=300&h=400&fit=crop"
          alt="Alimento para gatos"
          class="product-slider__product"
        >
        <img
          src="https://images.unsplash.com/photo-1574158622682-e40e69881006?w=400&h=500&fit=crop"
          alt="Gato"
          class="product-slider__pet"
        >
      </div>
    </div>
    <div class="product-slider__dots">
      <span class="product-slider__dot product-slider__dot--active"></span>
      <span class="product-slider__dot"></span>
      <span class="product-slider__dot"></span>
    </div>
  </section>

  {{-- Split Columns - Dogs & Cats --}}
  <section class="split-columns">
    {{-- Columna Perros --}}
    <div class="split-columns__col split-columns__col--dogs">
      <div class="split-columns__content">
        <img
          src="{{ Vite::asset('resources/images/mundomascota-logo.png') }}"
          alt="Mundo Mascota"
          class="split-columns__brand"
        >
        <span class="split-columns__label">Original</span>
        <div class="split-columns__icon">
          <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
            <path d="M4.5 12c0-1.5.5-2.5 1.5-3.5S8 7 9.5 7c1 0 2 .5 2.5 1 .5-.5 1.5-1 2.5-1 1.5 0 2.5.5 3.5 1.5s1.5 2 1.5 3.5c0 2-1.5 4-4 6l-3.5 2.5L8.5 18c-2.5-2-4-4-4-6z"/>
            <circle cx="7" cy="4" r="1.5"/>
            <circle cx="12" cy="3" r="1.5"/>
            <circle cx="17" cy="4" r="1.5"/>
          </svg>
        </div>
        <h3 class="split-columns__title">MEJORA LA NUTRICIÓN<br>DE TU PERRO</h3>
      </div>
      <img
        src="https://images.unsplash.com/photo-1568640347023-a616a30bc3bd?w=300&h=400&fit=crop"
        alt="Alimento para perros"
        class="split-columns__product"
      >
    </div>

    {{-- Columna Gatos --}}
    <div class="split-columns__col split-columns__col--cats">
      <div class="split-columns__content">
        <img
          src="{{ Vite::asset('resources/images/mundomascota-logo.png') }}"
          alt="Mundo Mascota"
          class="split-columns__brand"
        >
        <span class="split-columns__label">Original Cat</span>
        <div class="split-columns__icon">
          <svg width="60" height="60" viewBox="0 0 24 24" fill="white">
            <path d="M12 2C9 2 7 4 7 7v2c-1 0-2 1-2 2v7c0 2 2 4 4 4h6c2 0 4-2 4-4v-7c0-1-1-2-2-2V7c0-3-2-5-5-5zm-2 8c.5 0 1 .5 1 1s-.5 1-1 1-1-.5-1-1 .5-1 1-1zm4 0c.5 0 1 .5 1 1s-.5 1-1 1-1-.5-1-1 .5-1 1-1zm-2 3l1.5 1.5L12 16l-1.5-1.5L12 13z"/>
            <path d="M4 6l2-4 1 3-3 1zm16 0l-2-4-1 3 3 1z"/>
          </svg>
        </div>
        <h3 class="split-columns__title">ALIMENTA LOS INSTINTOS<br>DE TU GATO</h3>
      </div>
      <img
        src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=300&h=400&fit=crop"
        alt="Alimento para gatos"
        class="split-columns__product"
      >
    </div>
  </section>

  {{-- Productos Destacados --}}
  <section class="featured-products">
    <div class="container">
      <h2 class="section-title">Nuestros Productos</h2>
      <div class="products-grid">
        <div class="product-card">
          <div class="product-image">
            <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400&h=500&fit=crop" alt="Producto">
          </div>
          <h3 class="product-name">Alimento Premium Perro</h3>
          <p class="product-price">$25.990</p>
          <a href="#" class="product-btn">Ver más</a>
        </div>

        <div class="product-card">
          <div class="product-image">
            <img src="https://images.unsplash.com/photo-1615789591457-74a63395c990?w=400&h=500&fit=crop" alt="Producto">
          </div>
          <h3 class="product-name">Alimento Premium Gato</h3>
          <p class="product-price">$22.990</p>
          <a href="#" class="product-btn">Ver más</a>
        </div>

        <div class="product-card">
          <div class="product-image">
            <img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?w=400&h=500&fit=crop" alt="Producto">
          </div>
          <h3 class="product-name">Snacks Naturales</h3>
          <p class="product-price">$8.990</p>
          <a href="#" class="product-btn">Ver más</a>
        </div>
      </div>
    </div>
  </section>

  {{-- Sobre Nosotros --}}
  <section class="about">
    <div class="container">
      <div class="about-content">
        <div class="about-text">
          <h2>Sobre Nosotros</h2>
          <p>Nos dedicamos a proporcionar la mejor nutrición para tus mascotas con ingredientes naturales y frescos de la más alta calidad.</p>
          <a href="#" class="btn-secondary">Conoce más</a>
        </div>
        <div class="about-image">
          <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=600&h=400&fit=crop" alt="Mascotas">
        </div>
      </div>
    </div>
  </section>
@endsection