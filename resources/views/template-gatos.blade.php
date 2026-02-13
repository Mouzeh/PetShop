{{--
  Template Name: Página Gatos
--}}

@extends('layouts.app')

@section('content')
  {{-- Hero Section Gatos --}}
  <section class="category-hero category-hero--cats">
    <div class="category-hero__bg">
      {{--
        PERSONALIZABLE: Coloca tus archivos en resources/images/
        - Imagen: hero.paragatos.jpg
        - Video: hero.paragatos.mp4 (opcional, tiene prioridad sobre imagen)
      --}}
      @if (file_exists(resource_path('images/hero.paragatos.mp4')))
        <video autoplay muted loop playsinline class="category-hero__bg-video">
          <source src="{{ Vite::asset('resources/images/hero.paragatos.mp4') }}" type="video/mp4">
        </video>
      @else
        <img
          src="{{ Vite::asset('resources/images/hero.paragatos.jpg') }}"
          alt="Gato elegante"
          class="category-hero__bg-image"
        >
      @endif
    </div>
    <div class="category-hero__overlay"></div>
    <div class="category-hero__content">
      <div class="category-hero__badge">Nutrición Felina</div>
      <h1 class="category-hero__title">
        ALIMENTO PARA<br>
        <span>GATOS</span>
      </h1>
      <p class="category-hero__subtitle">
        Nutrición biológicamente apropiada que honra los instintos felinos con proteínas de alta calidad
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
  <div class="category-divider category-divider--cats">
    <span class="category-divider__line"></span>
    <span class="category-divider__icon">
      {{-- Icono de gato --}}
      <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2C9 2 7 4 7 7v2c-1 0-2 1-2 2v7c0 2 2 4 4 4h6c2 0 4-2 4-4v-7c0-1-1-2-2-2V7c0-3-2-5-5-5zm-2 8c.5 0 1 .5 1 1s-.5 1-1 1-1-.5-1-1 .5-1 1-1zm4 0c.5 0 1 .5 1 1s-.5 1-1 1-1-.5-1-1 .5-1 1-1z"/>
        <path d="M4 6l2-4 1 3-3 1zm16 0l-2-4-1 3 3 1z"/>
      </svg>
    </span>
    <span class="category-divider__line"></span>
  </div>

  {{-- Etapas de Vida --}}
  <section id="etapas" class="life-stages">
    <div class="container">
      <div class="life-stages__header">
        <h2 class="life-stages__title">ETAPAS DE VIDA</h2>
        <p class="life-stages__subtitle">Nutrición específica para cada momento de su vida felina</p>
      </div>

      <div class="life-stages__grid">
        {{-- Gatito --}}
        <div class="life-stage-card life-stage-card--cat">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen gatito --}}
            <img
              src="https://images.unsplash.com/photo-1595433707802-6b2626ef1c91?w=600&h=400&fit=crop"
              alt="Gatito"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">0-12 meses</span>
            <h3 class="life-stage-card__title">Gatito</h3>
            <p class="life-stage-card__text">
              Alto contenido proteico para el desarrollo muscular, óseo y cerebral óptimo.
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
        <div class="life-stage-card life-stage-card--cat life-stage-card--featured">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen adulto --}}
            <img
              src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600&h=400&fit=crop"
              alt="Gato adulto"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">1-7 años</span>
            <h3 class="life-stage-card__title">Adulto</h3>
            <p class="life-stage-card__text">
              Nutrición equilibrada para mantener un peso ideal y pelaje brillante.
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
        <div class="life-stage-card life-stage-card--cat">
          <div class="life-stage-card__image">
            {{-- PERSONALIZABLE: Imagen senior --}}
            <img
              src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=600&h=400&fit=crop"
              alt="Gato senior"
            >
            <div class="life-stage-card__overlay"></div>
          </div>
          <div class="life-stage-card__content">
            <span class="life-stage-card__label">7+ años</span>
            <h3 class="life-stage-card__title">Senior</h3>
            <p class="life-stage-card__text">
              Fórmulas con apoyo renal y articular para una vejez saludable y activa.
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
  <section class="benefits-section benefits-section--cats">
    <div class="benefits-section__bg">
      {{-- PERSONALIZABLE: Imagen de fondo beneficios --}}
      <img
        src="https://images.unsplash.com/photo-1495360010541-f48722b34f7d?w=1920&q=80"
        alt="Gato en naturaleza"
      >
    </div>
    <div class="benefits-section__overlay"></div>
    <div class="container">
      <div class="benefits-section__content">
        <h2 class="benefits-section__title">ALIMENTA SUS INSTINTOS FELINOS</h2>
        <div class="benefits-section__divider"></div>
        <p class="benefits-section__text">
          Los gatos son carnívoros obligados. Nuestras fórmulas reflejan su dieta natural
          con proteínas animales de primera calidad.
        </p>

        <div class="benefits-grid">
          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">90% Animal</h4>
            <p class="benefit-item__text">Ingredientes de origen animal para carnívoros obligados</p>
          </div>

          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">Taurina Natural</h4>
            <p class="benefit-item__text">Esencial para la salud cardíaca y visual felina</p>
          </div>

          <div class="benefit-item">
            <div class="benefit-item__icon">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </div>
            <h4 class="benefit-item__title">Salud Urinaria</h4>
            <p class="benefit-item__text">pH balanceado para prevenir problemas urinarios</p>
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
  <section class="special-diets special-diets--cats">
    <div class="container">
      <h2 class="special-diets__title">DIETAS ESPECIALES</h2>
      <p class="special-diets__subtitle">Soluciones nutricionales para necesidades específicas</p>

      <div class="special-diets__grid">
        {{-- Sin Granos --}}
        <a href="#" class="diet-card diet-card--cat">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Sin Granos</h3>
          <p class="diet-card__text">Fórmulas grain-free</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Indoor --}}
        <a href="#" class="diet-card diet-card--cat">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Indoor</h3>
          <p class="diet-card__text">Para gatos de interior</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Bolas de Pelo --}}
        <a href="#" class="diet-card diet-card--cat">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Bolas de Pelo</h3>
          <p class="diet-card__text">Control hairball</p>
          <span class="diet-card__arrow">→</span>
        </a>

        {{-- Esterilizados --}}
        <a href="#" class="diet-card diet-card--cat">
          <div class="diet-card__icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </div>
          <h3 class="diet-card__title">Esterilizados</h3>
          <p class="diet-card__text">Control de peso</p>
          <span class="diet-card__arrow">→</span>
        </a>
      </div>
    </div>
  </section>

  {{-- Productos Grid (WooCommerce Ready) --}}
  <section id="productos" class="products-section">
    <div class="container">
      <div class="products-section__header">
        <h2 class="products-section__title">NUESTROS PRODUCTOS PARA GATOS</h2>
        <p class="products-section__subtitle">Selecciona el alimento ideal para tu felino</p>
      </div>

      {{-- Filtros --}}
      <div class="products-filter">
        <button class="products-filter__btn products-filter__btn--active" data-filter="all">Todos</button>
        <button class="products-filter__btn" data-filter="gatito">Gatito</button>
        <button class="products-filter__btn" data-filter="adulto">Adulto</button>
        <button class="products-filter__btn" data-filter="senior">Senior</button>
        <button class="products-filter__btn" data-filter="indoor">Indoor</button>
      </div>

      {{-- Grid de Productos - Placeholder para WooCommerce --}}
      <div class="products-grid products-grid--category">
        {{--
          WOOCOMMERCE: Aquí irán los productos dinámicos
          Por ahora mostramos placeholders personalizables
        --}}

        {{-- Producto 1 --}}
        <div class="product-card-v2 product-card-v2--cat">
          <div class="product-card-v2__badge">Más Vendido</div>
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=400&h=500&fit=crop"
              alt="Alimento Premium Gato Adulto"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Gato Adulto</span>
            <h3 class="product-card-v2__title">Cat & Kitten</h3>
            <p class="product-card-v2__description">Pollo fresco, pavo y pescado</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$42.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 2 --}}
        <div class="product-card-v2 product-card-v2--cat">
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1574158622682-e40e69881006?w=400&h=500&fit=crop"
              alt="Alimento Gatito"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Gatito</span>
            <h3 class="product-card-v2__title">Kitten</h3>
            <p class="product-card-v2__description">Alto en proteínas para crecimiento</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$44.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 3 --}}
        <div class="product-card-v2 product-card-v2--cat">
          <div class="product-card-v2__badge product-card-v2__badge--new">Nuevo</div>
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1615789591457-74a63395c990?w=400&h=500&fit=crop"
              alt="Six Fish Gato"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Sin Granos</span>
            <h3 class="product-card-v2__title">Six Fish</h3>
            <p class="product-card-v2__description">6 variedades de pescado fresco</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$48.990</span>
              <a href="#" class="product-card-v2__btn">Ver Producto</a>
            </div>
          </div>
        </div>

        {{-- Producto 4 --}}
        <div class="product-card-v2 product-card-v2--cat">
          <div class="product-card-v2__image">
            <img
              src="https://images.unsplash.com/photo-1511044568932-338cba0ad803?w=400&h=500&fit=crop"
              alt="Fit & Trim"
            >
          </div>
          <div class="product-card-v2__content">
            <span class="product-card-v2__category">Indoor</span>
            <h3 class="product-card-v2__title">Fit & Trim</h3>
            <p class="product-card-v2__description">Control de peso para gatos indoor</p>
            <div class="product-card-v2__footer">
              <span class="product-card-v2__price">$46.990</span>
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
  <section class="category-cta category-cta--cats">
    <div class="category-cta__bg">
      <img
        src="https://images.unsplash.com/photo-1526336024174-e58f5cdd8e13?w=1920&q=80"
        alt="Gato feliz"
      >
    </div>
    <div class="category-cta__overlay"></div>
    <div class="container">
      <div class="category-cta__content">
        <h2 class="category-cta__title">¿LISTO PARA ALIMENTAR SUS INSTINTOS?</h2>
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
