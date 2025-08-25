@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
<main>

    {{-- <section class="swiper-container js-swiper-slider swiper-number-pagination slideshow" data-settings='{
        "autoplay": {
          "delay": 5000
        },
        "slidesPerView": 1,
        "effect": "fade",
        "loop": true
      }'>
      <div class="swiper-wrapper">
        @foreach ($slides as $slide)
        
        <div class="swiper-slide">
          <div class="overflow-hidden position-relative h-100">
            <div class="slideshow-character position-absolute bottom-0 pos_right-center">
              <img loading="lazy" src="{{ asset ('uploads/slides')}}/{{ $slide->image }}" width="542" height="733"
                alt="Woman Fashion 1"
                class="slideshow-character__img animate animate_fade animate_btt animate_delay-9 w-auto h-auto" />
              <div class="character_markup type2">
                <p class="text-uppercase font-sofia mark-grey-color animate animate_fade animate_btt animate_delay-10 mb-0">
                 {{ $slide->tagline }}</p>
              </div>
            </div>
            <div class="slideshow-text container position-absolute start-50 top-50 translate-middle">
              <h6 class="text_dash text-uppercase fs-base fw-medium animate animate_fade animate_btt animate_delay-3">
                New Arrivals</h6>
              <h2 class="h2 fw-normal mb-0 animate animate_fade animate_btt animate_delay-5">{{ $slide->title }}</h2>
              <h2 class="h2 fw-bold animate animate_fade animate_btt animate_delay-5">{{ $slide->subtitle }}</h2>
              <a href="{{ $slide->link }}"
                class="btn-link btn-link_lg default-underline fw-medium animate animate_fade animate_btt animate_delay-7">Shop
                Now</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="container">
        <div
          class="slideshow-pagination slideshow-number-pagination d-flex align-items-center position-absolute bottom-0 mb-5">
        </div>
      </div>
    </section> --}}
  
    <!-- Hero Carousel -->
    <section>
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner" style="height: 120vh;">

          <!-- Slide 1 -->
          <div class="carousel-item active"> 
            <div 
              class="d-block w-100 h-200 mt-5"
              style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url({{ asset('assets/images/bg-1.jpg') }}) center center/cover no-repeat; min-height: 110vh;">
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <h1 class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2.5rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Glow in every glance.</h1>
                <p class="lead mb-4">Mini Jade isn’t just a bag, she’s your spark.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-item"> 
            <div 
              class="hero-section d-block w-100 mt-5"
               style="background: url('{{ asset('assets/images/bg-2.jpg') }}') center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <h1 class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2.5rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Grace in every curve.</h1>
                <p class="lead mb-4">Mini Jade isn’t just a bag, she’s a statement.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="carousel-item"> 
            <div 
              class="hero-section d-block w-100 mt-5"
              style="background: url('{{ asset('assets/images/bg-3.jpg') }}') center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <h1 class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2.5rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Chic & Confident.</h1>
                <p class="lead mb-5">The Désíre Box Bag doesn’t follow the dress code, it sets it.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>
          
          <!-- Slide 4 -->
          <div class="carousel-item"> 
            <div 
              class="hero-section d-block w-100 mt-5"
              style="background: url('{{ asset('assets/images/bg-4.jpg') }}') center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <h1 class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2.5rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Bold & Alluring</h1>
                <p class="lead mb-4">Designed to be noticed, Desired to be held.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>
          <!-- Slide 5 -->
          <div class="carousel-item"> 
            <div 
              class="d-block w-100 h-200 mt-5"
              style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url({{ asset('assets/images/bg-5.jpg') }}) center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <p class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Designed to turn heads, crafted to last, <br>your ultimate statement piece</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>
          <!-- Slide 6 -->
          <div class="carousel-item"> 
            <div 
              class="d-block w-100 h-200 mt-5"
              style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url({{ asset('assets/images/bg-6.jpg') }}) center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-center h-100 align-items-center text-center">
                <p class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Bold moves. Sharp style. <br> Unstoppable energy.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>
          <!-- Slide 7 -->
          <div class="carousel-item"> 
            <div 
              class="hero-section d-block w-100 mt-5"
              style="background: url('{{ asset('assets/images/bg-7.jpg') }}') center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-end align-items-center text-start pb-5">
                <p class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">Oyin: chic, <span style="color: black">sleek, and</span> made to be seen</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>

          <!-- Slide 8 -->
          <div class="carousel-item"> 
            <div 
              class="hero-section d-block w-100 mt-5"
              style="background: url('{{ asset('assets/images/bg-8.jpg') }}') center center/cover no-repeat; min-height: 110vh;">
              
              <div class="carousel-caption d-flex flex-column justify-content-end align-items-center text-start pb-5">
                <p class="display-6 fw-bold"
                  style="font-family: Lato;
                        font-weight: 800;
                        font-size: 2rem;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #fff;
                        line-height: 1.2;">
                       Make every entrance <br>unforgettable with the Oyin Bag.</p>
                <button 
                  style="background-color: transparent; border: 2px solid #fff; border-radius: 10px; width: 100px; padding: 6px 0; transition: background-color 0.3s;"
                  onmouseover="this.style.backgroundColor='white'; this.firstElementChild.style.color='black'"
                  onmouseout="this.style.backgroundColor='transparent'; this.firstElementChild.style.color='white'">
                  <a href="{{ route('shop.index') }}" style="text-decoration: none; color: white; display: block; width: 100%;">Buy Now</a>
                </button>
              </div>
            </div>
          </div>
        
        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </section>

    <div class="container mw-1620 bg-white border-radius-10">
      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>
      <section class="category-carousel container">
        <h2 class="section-title text-center mb-3 pb-xl-2 mb-xl-4">Take A Glance At Our Categories Of Bags</h2>

        <div class="position-relative">
          <div class="swiper-container js-swiper-slider" data-settings='{
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 8,
              "slidesPerGroup": 1,
              "effect": "none",
              "loop": true,
              "navigation": {
                "nextEl": ".products-carousel__next-1",
                "prevEl": ".products-carousel__prev-1"
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "slidesPerGroup": 2,
                  "spaceBetween": 15
                },
                "768": {
                  "slidesPerView": 4,
                  "slidesPerGroup": 4,
                  "spaceBetween": 30
                },
                "992": {
                  "slidesPerView": 6,
                  "slidesPerGroup": 1,
                  "spaceBetween": 45,
                  "pagination": false
                },
                "1200": {
                  "slidesPerView": 8,
                  "slidesPerGroup": 1,
                  "spaceBetween": 60,
                  "pagination": false
                }
              }
            }'>
            <div class="swiper-wrapper">
              @foreach ($categories as $category)
              <div class="swiper-slide">
                <img loading="lazy" class="w-100 h-auto mb-3" src="{{ asset('uploads/categories')}}/{{ $category->image }}" width="124"
                  height="124" alt="" />
                <div class="text-center">
                  <a href="{{ route('shop.index', ['categories'=>$category->id]) }}" class="menu-link fw-medium" style="font-size: 13px; font-family: inherit; text-decoration:none;">{{ $category->name }}</a>
                </div>
              </div>
              @endforeach
              {{-- <div class="swiper-slide">
                <img loading="lazy" class="w-100 h-auto mb-3" src="{{ asset ('assets/images/home/demo3/category_8.png') }}" width="124"
                  height="124" alt="" />
                <div class="text-center">
                  <a href="#" class="menu-link fw-medium">Kids<br />Tops</a>
                </div>
              </div> --}}
            </div><!-- /.swiper-wrapper -->
          </div><!-- /.swiper-container js-swiper-slider -->

          <div
            class="products-carousel__prev products-carousel__prev-1 position-absolute top-50 d-flex align-items-center justify-content-center">
            <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_prev_md" />
            </svg>
          </div><!-- /.products-carousel__prev -->
          <div
            class="products-carousel__next products-carousel__next-1 position-absolute top-50 d-flex align-items-center justify-content-center">
            <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_next_md" />
            </svg>
          </div><!-- /.products-carousel__next -->
        </div><!-- /.position-relative -->
      </section>

      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

      <section class="hot-deals container">
        <h2 class="section-title text-center mb-3 pb-xl-3 mb-xl-4">Hot Deals</h2>
        <div class="row">
          <div
            class="col-md-6 col-lg-4 col-xl-20per d-flex align-items-center flex-column justify-content-center py-4 align-items-md-start">
            <h2>Summer Sale</h2>
            <h2 class="fw-bold">Up to 10% Off</h2>

            <div class="position-relative d-flex align-items-center text-center pt-xxl-4 js-countdown mb-3"
              data-date="30-5-2025" data-time="12:50">
              <div class="day countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Days</span>
              </div>

              <div class="hour countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Hours</span>
              </div>

              <div class="min countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Mins</span>
              </div>

              <div class="sec countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Sec</span>
              </div>
            </div>

            <a href="{{ route('shop.index') }}" class="btn-link default-underline text-uppercase fw-medium mt-3" style="font-size: 14px; font-family: inherit; text-decoration:none;">View All</a>
          </div>
          <div class="col-md-6 col-lg-8 col-xl-80per">
            <div class="position-relative">
              <div class="swiper-container js-swiper-slider" data-settings='{
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": 4,
                  "slidesPerGroup": 4,
                  "effect": "none",
                  "loop": false,
                  "breakpoints": {
                    "320": {
                      "slidesPerView": 2,
                      "slidesPerGroup": 2,
                      "spaceBetween": 14
                    },
                    "768": {
                      "slidesPerView": 2,
                      "slidesPerGroup": 3,
                      "spaceBetween": 24
                    },
                    "992": {
                      "slidesPerView": 3,
                      "slidesPerGroup": 1,
                      "spaceBetween": 30,
                      "pagination": false
                    },
                    "1200": {
                      "slidesPerView": 4,
                      "slidesPerGroup": 1,
                      "spaceBetween": 30,
                      "pagination": false
                    }
                  }
                }'>
                <div class="swiper-wrapper">
                  
                  @foreach ($fproducts as $fproduct)  
                  <div class="swiper-slide product-card product-card_style3">
                    <div class="pc__img-wrapper">
                      <a href="{{ route('shop.product.details',['product_slug'=>$fproduct->slug]) }}">
                        <img loading="lazy" src="{{ asset('uploads/products')}}/{{ $fproduct->image }}" width="258" height="313"
                          alt="{{ $fproduct->name }}" class="pc__img">
                        
                      </a>
                    </div>

                    <div class="pc__info position-relative">
                      <h6 class="pc__title"><a href="{{ route('shop.product.details',['product_slug'=>$fproduct->slug]) }}" style="text-decoration: none; color: rgb(198, 14, 124)" >{{ $fproduct->name }}</a></h6>
                      <div class="product-card__price d-flex">
                        <span class="money price text-secondary">
                          {{-- @if ($fproduct->sales_price)
                              <s>#{{ $fproduct->regular_price }}</s> #{{ $fproduct->sales_price }}
                          @else
                            #{{ $fproduct->regular_price }}
                          @endif --}} 
                         ₦{{ $fproduct->regular_price }}
                        </span>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div><!-- /.swiper-wrapper -->
              </div><!-- /.swiper-container js-swiper-slider -->
            </div><!-- /.position-relative -->
          </div>
        </div>
      </section>

      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

      <section class="category-banner container">
        <div class="row">
          <div class="col-md-6">
            <div class="category-banner__item border-radius-10 mb-5">
              <img loading="lazy" class="h-auto" src="{{ asset ('assets/images/desire-home.jpg') }}" width="690" height="665"
                alt="" />
              <div class="category-banner__item-mark">
                Starting at #45,000
              </div>
              <div class="category-banner__item-content">
                <h3 class="mb-0">Lunar Silver Désiré Box Bag</h3>
                <a href="{{ route('shop.index') }}" class="btn-link default-underline text-uppercase fw-medium" style="font-size: 13px; font-family: inherit; text-decoration:none;">Shop Now</a>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="category-banner__item border-radius-10 mb-5">
              <img loading="lazy" class="h-auto" src="{{ asset ('assets/images/fuschia-home.jpg') }}" width="690" height="665"
                alt="" />
              <div class="category-banner__item-mark">
                Starting at #50,000
              </div>
              <div class="category-banner__item-content">
                <h3 class="mb-0">Fuchsia Royale Mini Jade</h3>
                <a href="{{ route('shop.index') }}" class="btn-link default-underline text-uppercase fw-medium" style="font-size: 13px; font-family: inherit; text-decoration:none;">Shop Now</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

      <section class="products-grid container">
        <h2 class="section-title text-center mb-3 pb-xl-3 mb-xl-4">Featured Products</h2>

        <div class="row">
          @foreach ($sproducts as $sproduct)
          <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card product-card_style3 mb-3 mb-md-4 mb-xxl-5">
              <div class="pc__img-wrapper">
                <a href="{{ route('shop.product.details',['product_slug'=>$sproduct->slug]) }}">
                  <img loading="lazy" src="{{ asset ('uploads/products') }}/{{ $sproduct->image }}" width="330" height="400"
                    alt="{{ $fproduct->name }}" class="pc__img">
                </a>
              </div>

              <div class="pc__info position-relative">
                <h6 class="pc__title"><a style="text-decoration: none" href="{{ route('shop.product.details',['product_slug'=>$sproduct->slug]) }}">{{ $sproduct->name }}</a></h6>
                <div class="product-card__price d-flex align-items-center">
                  <span class="money price text-secondary">
                    {{-- @if ($fproduct->sales_price)
                              <s>${{ $sproduct->regular_price }}</s> ${{ $sproduct->sales_price }}
                          @else
                           
                          @endif --}}
                           #{{ $sproduct->regular_price }}
                  </span>
                </div>

              </div>
            </div>
          </div>
          @endforeach
        </div>

      </section>
    </div>

    <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>


  </main>
  <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const btn = document.querySelector('button.btn');
  btn.addEventListener('mouseover', () => {
    btn.style.background = 'white';
    btn.querySelector('a').style.color = 'black';
  });
  btn.addEventListener('mouseout', () => {
    btn.style.background = 'transparent';
    btn.querySelector('a').style.color = 'white';
  });
</script>
@endsection