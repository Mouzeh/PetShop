{{--
  Template Name: Página Perros
--}}

@extends('layouts.app')

@section('content')
  {{-- Hero Section Perros --}}
  <section class="category-hero category-hero--dogs">
    <div class="category-hero__bg">
      {{--
        PERSONALIZABLE: Coloca tus archivos en resources/images/
        - Imagen: hero.paraperros.jpg
        - Video: hero.paraperros.mp4 (opcional, tiene prioridad sobre imagen)
      --}}
      @if (file_exists(resource_path('images/hero.paraperros.mp4')))
        <video autoplay muted loop playsinline class="category-hero__bg-video">
          <source src="{{ Vite::asset('resources/images/hero.paraperros.mp4') }}" type="video/mp4">
        </video>
      @else
        <img
          src="{{ Vite::asset('resources/images/hero.paraperros.jpg') }}"
          alt="Perro feliz"
          class="category-hero__bg-image"
        >
      @endif
    </div>
    <div class="category-hero__overlay"></div>
    <div class="category-hero__content">
      <div class="category-hero__badge">Nutrición Premium</div>
      <h1 class="category-hero__title">
        ALIMENTO PARA<br>
        <span>PERROS</span>
      </h1>
      <p class="category-hero__subtitle">
        Nutrición biológicamente apropiada con ingredientes frescos y regionales para nutrir como lo haría la naturaleza
      </p>
      <div class="category-hero__ctas">
        <a href="#productos" class="category-hero__btn category-hero__btn--primary">
          Ver Productos
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="#etapas" class="category-hero__btn category-hero__btn--secondary">
          Etapas de Vida
        </a>
      </div>
    </div>
    {{-- Scroll Indicator --}}
    <div class="category-hero__scroll">
      <span>Descubre más</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 5v14M5 12l7 7 7-7"/>
      </svg>
    </div>
  </section>

  {{-- Línea decorativa --}}
  <div class="category-divider">
    <span class="category-divider__line"></span>
    <span class="category-divider__icon">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
        <path d="M4.5 12c0-1.5.5-2.5 1.5-3.5S8 7 9.5 7c1 0 2 .5 2.5 1 .5-.5 1.5-1 2.5-1 1.5 0 2.5.5 3.5 1.5s1.5 2 1.5 3.5c0 2-1.5 4-4 6l-3.5 2.5L8.5 18c-2.5-2-4-4-4-6z"/>
      </svg>
    </span>
    <span class="category-divider__line"></span>
  </div>

  {{-- Etapas de Vida --}}
  <section id="etapas" class="life-stages">
    <div class="container">
      <div class="life-stages__header">
        <h2 class="life-stages__title">ETAPAS DE VIDA</h2>
        <p class="life-stages__subtitle">Nutrición específica para cada momento de su vida</p>
      </div>

      <div class="life-stages__grid">
        {{-- Cachorro --}}
        <div class="life-stage-card">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen cachorro --}}
            <img
              src="https://images.unsplash.com/photo-1546527868-ccb7ee7dfa6a?w=600&h=400&fit=crop"
              alt="Cachorro"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">0-12 meses</span>
            <h3 class="life-stage-card__title">Cachorro</h3>
            <p class="life-stage-card__text">
              Fórmulas ricas en proteínas para el desarrollo óptimo de huesos, músculos y cerebro.
            </p>
            <a href="#" class="life-stage-card__link">
              Ver productos
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

        {{-- Adulto --}}
        <div class="life-stage-card life-stage-card--featured">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen adulto --}}
            <img
              src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&h=400&fit=crop"
              alt="Perro adulto"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">1-7 años</span>
            <h3 class="life-stage-card__title">Adulto</h3>
            <p class="life-stage-card__text">
              Nutrición equilibrada para mantener energía, vitalidad y un peso saludable.
            </p>
            <a href="#" class="life-stage-card__link">
              Ver productos
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

        {{-- Senior --}}
        <div class="life-stage-card">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen senior --}}
            <img
              src="https://images.unsplash.com/photo-1518717758536-85ae29035b6d?w=600&h=400&fit=crop"
              alt="Perro senior"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">7+ años</span>
            <h3 class="life-stage-card__title">Senior</h3>
            <p class="life-stage-card__text">
              Fórmulas con apoyo articular y antioxidantes para una vejez activa y saludable.
            </p>
            <a href="#" class="life-stage-card__link">
              Ver productos
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Sección Beneficios --}}
  <section class="benefits-section benefits-section--dogs">
    <div class="benefits-section__bg">
      {{-- PERSONALIZABLE: Imagen de fondo beneficios --}}
      <img
        src="https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=1920&q=80"
        alt="Naturaleza"
      >
    </div>
    <div class="benefits-section__overlay"></div>
    <div class="container">
      <div class="benefits-section__content">
        <h2 class="benefits-section__title">NUTRE COMO LO HARÍA LA NATURALEZA</h2>
        <div class="benefits-section__divider"></div>
        <p class="benefits-section__text">
          Nuestros alimentos están elaborados con ingredientes frescos y regionales,
          proporcionando una dieta rica en proteínas animales de calidad.
        </p>

        <div class="benefits-grid">
          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">Ingredientes Frescos</h4>
            <p class="benefit-item__text">Carnes frescas y regionales de proveedores locales</p>
          </div>

          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">Sin Granos</h4>
            <p class="benefit-item__text">Opciones grain-free para perros con sensibilidades</p>
          </div>

          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">Alta Proteína</h4>
            <p class="benefit-item__text">85% de ingredientes de origen animal</p>
          </div>
        </div>

        <a href="#productos" class="benefits-section__cta">
          Explora Nuestros Alimentos
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </section>

  {{-- Dietas Especiales --}}
  <section class="special-diets">
    <div class="container">
      <h2 class="special-diets__title">DIETAS ESPECIALES</h2>
      <p class="special-diets__subtitle">Soluciones nutricionales para necesidades específicas</p>

      <div class="special-diets__grid">
        {{-- Sin Granos --}}
        <a href="#" class="diet-card">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Sin Granos</h3>
          <p class="diet-card__text">Fórmulas grain-free</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Peso Saludable --}}
        <a href="#" class="diet-card">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 3v18M3 12h18"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Peso Saludable</h3>
          <p class="diet-card__text">Control de peso</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Piel y Pelaje --}}
        <a href="#" class="diet-card">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Piel & Pelaje</h3>
          <p class="diet-card__text">Omega 3 y 6</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Digestión Sensible --}}
        <a href="#" class="diet-card">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Digestión Sensible</h3>
          <p class="diet-card__text">Fácil digestión</p>
          <span class="diet-card__arrow">→</span>
        </a>
      </div>
    </div>
  </section>

  {{-- Productos Grid (WooCommerce Ready) --}}
  <section id="productos" class="products-section">
    <div class="container">
      <div class="products-section__header">
        <h2 class="products-section__title">NUESTROS PRODUCTOS PARA PERROS</h2>
        <p class="products-section__subtitle">Selecciona el alimento ideal para tu compañero</p>
      </div>

      {{-- Filtros --}}
      <div class="products-filter">
        <button class="products-filter__btn products-filter__btn--active" data-filter="all">Todos</button>
        <button class="products-filter__btn" data-filter="cachorro">Cachorro</button>
        <button class="products-filter__btn" data-filter="adulto">Adulto</button>
        <button class="products-filter__btn" data-filter="senior">Senior</button>
        <button class="products-filter__btn" data-filter="grain-free">Sin Granos</button>
      </div>

      {{-- Grid de Productos - Placeholder para WooCommerce --}}
      <div class="products-grid products-grid--category">
        {{--
          WOOCOMMERCE: Aquí irán los productos dinámicos
          Por ahora mostramos placeholders personalizables
        --}}

        {{-- Producto 1 --}}
        <div class="product-card-v2">
          <div class="product-card-v2__badge">Más Vendido</div>
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1568640347023-a616a30bc3bd?w=400&h=500&fit=crop"
              alt="Alimento Premium Perro Adulto"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Perro Adulto</span>
            <h3 class="product-card-v2__title">Original Adulto</h3>
            <p class="product-card-v2__description">Pollo fresco, pavo y pescado</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$45.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 2 --}}
        <div class="product-card-v2">
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?w=400&h=500&fit=crop"
              alt="Alimento Cachorro"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Cachorro</span>
            <h3 class="product-card-v2__title">Puppy Large Breed</h3>
            <p class="product-card-v2__description">Para razas grandes en crecimiento</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$52.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 3 --}}
        <div class="product-card-v2">
          <div class="product-card-v2__badge product-card-v2__badge--new">Nuevo</div>
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=400&h=500&fit=crop"
              alt="Alimento Senior"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Senior</span>
            <h3 class="product-card-v2__title">Senior 7+</h3>
            <p class="product-card-v2__description">Con glucosamina y condroitina</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$48.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 4 --}}
        <div class="product-card-v2">
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=400&h=500&fit=crop"
              alt="Six Fish"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Sin Granos</span>
            <h3 class="product-card-v2__title">Six Fish</h3>
            <p class="product-card-v2__description">6 variedades de pescado fresco</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$54.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>
      </div>

      <div class="products-section__cta">
        <a href="/tienda" class="btn-primary-large">
          Ver Todos los Productos
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
    </div>
  </section>

  {{-- CTA Final --}}
  <section class="category-cta">
    <div class="category-cta__bg">
      <img
        src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=1920&q=80"
        alt="Perros felices"
      >
    </div>
    <div class="category-cta__overlay"></div>
    <div class="container">
      <div class="category-cta__content">
        <h2 class="category-cta__title">¿LISTO PARA MEJORAR SU NUTRICIÓN?</h2>
        <p class="category-cta__text">
          Encuentra el punto de venta más cercano o compra directamente en línea
        </p>
        <div class="category-cta__buttons">
          <a href="/tienda" class="category-cta__btn category-cta__btn--primary">
            Comprar Ahora
          </a>
          <a href="/donde-comprar" class="category-cta__btn category-cta__btn--secondary">
            Dónde Comprar
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
