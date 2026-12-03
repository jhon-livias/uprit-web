@extends('web.layouts.principal')
@section('content')
<div class="hero-banner hero-style-3 bg-image">
    <div class="swiper university-activator swiper-principal">
        <div class="swiper-wrapper">
            @foreach($sliders as $slider)
            <div class="swiper-slide slider-principal slider-con-video">
                @if($slider->video)
                <video class="slider-video" muted loop playsinline poster="{{ asset('web/imagenes/slider/slider01.webp') }}" @if($loop->first) autoplay preload="auto" @else preload="none" @endif>
                    @if($loop->first)
                    <source src="{{ asset('slider_principal_videos/' . $slider->video) }}" type="video/mp4">
                    @else
                    <source data-src="{{ asset('slider_principal_videos/' . $slider->video) }}" type="video/mp4">
                    @endif
                    Tu navegador no soporta videos HTML5.
                </video>
                @endif

                <div class="thumbnail-bg-content content-video">
                    <div class="container edublink-animated-shape">
                        <div class="row">
                            <div class="col-7">
                                <div class="banner-content">
                                    <span class="subtitle" data-sal="slide-up" data-sal-duration="1000">
                                        {{$slider->titulo_superior}}
                                    </span>

                                    <h1 class="title tit-sub" data-sal-delay="100" data-sal="slide-up" data-sal-duration="1000">
                                        {{$slider->titulo_principal}}
                                    </h1>

                                    <p data-sal-delay="200" data-sal="slide-up" data-sal-duration="1000">
                                        {{$slider->descripcion}}
                                    </p>

                                    <div class="banner-btn" data-sal-delay="400" data-sal="slide-up" data-sal-duration="1000">
                                        <a href="https://www.youtube.com/@comunidaduprit" target="_blank" class="edu-btn btn-secondary">
                                            Saber Más <i class="icon-4"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="hero-slider-bg-controls">
            <div class="swiper-slide-controls slide-prev">
                <i class="icon-west"></i>
            </div>
            <div class="swiper-slide-controls slide-next">
                <i class="icon-east"></i>
            </div>
        </div>
    </div>
</div>
@include('web.partials.home-flyers')
@include('web.partials.mision-vision-popup')
<section class="career-finder-band" aria-label="Buscador de carreras">
    <div class="container">
        @include('web.partials.career-finder', [
            'finderId' => 'career-finder-home',
            'finderContext' => 'home',
            'finderTitle' => 'Encuentra tu carrera',
        ])
    </div>
</section>

<div class="edu-about-area about-style-3">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                <div class="about-content">
                    <div class="section-title section-left">
                        <span class="pre-title">Sobre Nuestra Universidad</span>
                        <h2 class="title">Forjamos Líderes con
                            Estándares de Calidad
                            en la <span style="color:#91001E">Educación Superior</span>
                        </h2>
                        <span class="shape-line"><i class="icon-19"></i></span>
                    </div>
                    <div class="about-mvv">
                        <ul class="nav nav-tabs about-mvv__tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#about-edu" type="button" role="tab" aria-selected="true">
                                    <iconify-icon icon="mdi:target" aria-hidden="true"></iconify-icon>
                                    Misión
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#about-mission" type="button" role="tab" aria-selected="false">
                                    <iconify-icon icon="mdi:eye-outline" aria-hidden="true"></iconify-icon>
                                    Visión
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#about-vision" type="button" role="tab" aria-selected="false">
                                    <iconify-icon icon="mdi:star-outline" aria-hidden="true"></iconify-icon>
                                    Valores
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content about-mvv__content">
                            <div class="tab-pane fade show active" id="about-edu" role="tabpanel">
                                <div class="about-mvv__panel">
                                    <p>La Universidad Privada de Trujillo brinda una formación profesional integral y humanista de excelencia, generando conocimiento científico y tecnológico que contribuye al desarrollo armónico y sostenible de la sociedad, abordando los problemas, retos y desafíos sociales, económicos, culturales, y ambientales que la aquejan con un alto espíritu de responsabilidad social y ética.</p>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="about-mission" role="tabpanel">
                                <div class="about-mvv__panel">
                                    <p>Al 2027 nuestra universidad está integrada al mundo, reconocida por su aporte significativo al desarrollo humano, al responder a las demandas, retos y desafíos del entorno, favoreciendo con ello la competitividad y la sostenibilidad a través de la excelencia de sus egresados y la investigación e innovación actuando con un alto sentido de responsabilidad social y ética.</p>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="about-vision" role="tabpanel">
                                <ul class="about-mvv__values">
                                    <li>
                                        <span class="about-mvv__value-icon" aria-hidden="true">
                                            <iconify-icon icon="mdi:scale-balance"></iconify-icon>
                                        </span>
                                        <span>Conducta ética</span>
                                    </li>
                                    <li>
                                        <span class="about-mvv__value-icon" aria-hidden="true">
                                            <iconify-icon icon="mdi:handshake-outline"></iconify-icon>
                                        </span>
                                        <span>Trabajo colaborativo y vocación de servicio</span>
                                    </li>
                                    <li>
                                        <span class="about-mvv__value-icon" aria-hidden="true">
                                            <iconify-icon icon="mdi:account-tie-outline"></iconify-icon>
                                        </span>
                                        <span>Liderazgo y proactividad</span>
                                    </li>
                                    <li>
                                        <span class="about-mvv__value-icon" aria-hidden="true">
                                            <iconify-icon icon="mdi:lightbulb-on-outline"></iconify-icon>
                                        </span>
                                        <span>Innovación y creatividad</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image-gallery">
                    <img class="main-img-1" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800" src="{{asset('web/imagenes/about/about-04.webp')}}" alt="About Image" width="520" height="520" loading="lazy" decoding="async">
                    <img class="main-img-2" data-sal-delay="100" data-sal="slide-left" data-sal-duration="800" src="{{asset('web/imagenes/about/about-05.webp')}}" alt="About Image" width="280" height="350" loading="lazy" decoding="async">
                    <ul class="shape-group">
                        <li class="shape-1 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                            <img data-depth="2" src="{{asset('web/imagenes/shape-13.webp')}}" alt="" width="80" height="80" loading="lazy" decoding="async">
                        </li>
                        <li class="shape-2 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                            <img data-depth="-2" src="{{asset('web/assets/images/about/shape-39.png')}}" alt="" width="80" height="80" loading="lazy" decoding="async">
                        </li>
                        <li class="shape-3 scene" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                            <img data-depth="2" src="{{asset('web/imagenes/shape-07.webp')}}" alt="" width="80" height="80" loading="lazy" decoding="async">
                        </li>
                        <li class="shape-4" data-sal-delay="500" data-sal="fade" data-sal-duration="200">
                            <span></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <ul class="shape-group">
        <li class="shape-escudo">
            <img src="{{asset('web/imagenes/sello02.webp')}}" alt="" width="120" height="120" loading="lazy" decoding="async">
        </li>
        <li class="shape-5">
            <img class="rotateit" src="{{asset('web/imagenes/sello01.webp')}}" alt="" width="120" height="120" loading="lazy" decoding="async">
        </li>
        <li class="shape-6">
            <span></span>
        </li>
    </ul>
</div>
<div class="features-area-3">
    <div class="container">
        <div class="features-grid-wrap">
            <div class="features-box features-style-3 color-primary-style edublink-svg-animate">
                <div class="icon">
                    @include('web.partials.icons.icon01')
                </div>
                <div class="content">
                    <h4 class="title">Presencial</h4>
                    <p>80% créditos presenciales y un máximo de 20% de créditos virtuales.</p>
                </div>
            </div>
            <div class="features-box features-style-3 color-secondary-style edublink-svg-animate">
                <div class="icon">
                    @include('web.partials.icons.icon02')
                </div>
                <div class="content">
                    <h4 class="title">Semipresencial</h4>
                    <p>60% créditos virtuales y 40% créditos presenciales.</p>
                </div>
            </div>
            <div class="features-box features-style-3 color-extra02-style edublink-svg-animate">
                <div class="icon">
                    @include('web.partials.icons.icon03')
                </div>
                <div class="content">
                    <h4 class="title">A Distancia</h4>
                    <p>100% virtual desde donde estés y a tu ritmo.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="hero-banner hero-style-9 bd-slider-secundario">
    <div class="slider">
        <div class="container">
            <div class="swiper health-slider-content slider-secundario">
                <div class="swiper-wrapper">
                    @foreach($sliderscarrera as $slcarrera)
                    <div class="swiper-slide">
                        <div class="inner section-title">
                            <span class="pre-title color-primary pre-estudios">{{$slcarrera->carrera->categoria->nivelAcademico->nombre}}</span>
                            <h1 class="title">{{$slcarrera->carrera->nombre}}</h1>

                            <span class="course-level sp-nuevo">{{$slcarrera->carrera->categoria->nombre}}</span>
                            <p class="letra-gris descripcion-carrera-sl">{{$slcarrera->carrera->descripcion}}</p>
                            <div class="banner-btn">
                                <a href="{{route('web.detallecarrera', $slcarrera->carrera->id)}}"
                                    class="edu-btn btn-secondary d-flex align-items-center gap-2" style="width:180px; justify-content: center;">
                                    <iconify-icon icon="mdi:pencil" style="font-size:20px"></iconify-icon>
                                    <span>Postula Aquí</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
            <div class="swiper health-slider-main">
                <div class="swiper-wrapper">
                    @foreach($sliderscarrera as $slcarrera)
                    <div class="swiper-slide">
                        <div class="slide-image" @if($loop->first) data-background="{{ asset('slider_carreras_imagenes/' . $slcarrera->imagen) }}" @else data-bg-lazy="{{ asset('slider_carreras_imagenes/' . $slcarrera->imagen) }}" @endif>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
    <div class="hero-slider-bg-controls">
        <div class="swiper-slide-controls slide-prev">
            <i class="icon-west"></i>
        </div>
        <div class="swiper-slide-controls slide-next">
            <i class="icon-east"></i>
        </div>
    </div>
</div>

<div class="edu-categorie-area categorie-area-2 edu-section-gap uni-click">
    <div class="container">
        <div class="section-title section-center" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
            <span class="pre-title letra-blanca">NUESTRAS PLATAFORMAS</span>

            <h2 class="title letra-blanca">Tu Universidad en un solo clic</h2><span class="shape-line rojo-claro"><i class="icon-19"></i></span>
            <p class="letra-blanca">Gestiona tu vida académica con soluciones integrales que conectan tu talento con los recursos digitales más avanzados de la UPRIT. </p>
        </div>

        <div class="row g-5">
            <div class="col-lg-4 col-md-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-primary-style edublink-svg-animate fondo-transparente" href="https://intranet.uprit.edu.pe/" target="_blank" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M24.609,0c-9.956,0 -17.347,6.617 -17.573,15.732c-0.005,0.222 -0.041,0.428 -0.104,0.615l-3.81,11.434c-0.135,0.404 -0.08,0.843 0.151,1.2c0.228,0.36 0.604,0.593 1.027,0.64l2.104,0.236c0.357,0.038 0.626,0.338 0.626,0.698l0,6.38c0,1 0.426,1.953 1.17,2.62c0.744,0.667 1.741,0.986 2.733,0.873l2.041,-0.225l3.79,-0.423l-0.376,2.834c-0.08,0.602 0.104,1.208 0.505,1.667c0.398,0.456 0.978,0.717 1.585,0.717l18.63,0c0.596,0 1.17,-0.253 1.568,-0.698c0.398,-0.445 0.593,-1.038 0.53,-1.631l-1.011,-9.597c-0.096,-0.915 0.063,-1.829 0.461,-2.642c2.307,-4.73 3.529,-9.904 3.529,-14.963c0,-9.108 -7.229,-15.469 -17.578,-15.469Zm0,1.406c11.17,0 16.172,7.064 16.172,14.062c0,4.845 -1.173,9.808 -3.387,14.348c-0.514,1.049 -0.72,2.227 -0.596,3.403l1.011,9.597c0.022,0.201 -0.041,0.396 -0.179,0.547c-0.132,0.148 -0.321,0.231 -0.522,0.231l-18.63,0c-0.206,0 -0.393,-0.085 -0.527,-0.242c-0.137,-0.154 -0.195,-0.349 -0.168,-0.552l0.42,-3.178l2.263,-0.253c0.387,-0.044 0.665,-0.39 0.623,-0.775c-0.044,-0.387 -0.393,-0.667 -0.777,-0.623l-1.92,0.214l-7.614,0.846c-0.593,0.066 -1.195,-0.124 -1.64,-0.525c-0.453,-0.404 -0.703,-0.964 -0.703,-1.571l0,-6.38c0,-1.077 -0.807,-1.978 -1.879,-2.096l-2.101,-0.236l3.812,-11.431c0.104,-0.319 0.165,-0.665 0.173,-1.027c0.206,-8.319 7.004,-14.359 16.166,-14.359Zm0,2.109c-0.387,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.316,-0.703 -0.703,-0.703Zm-3.815,0.522c-0.091,-0.014 -0.187,-0.008 -0.28,0.016c-0.374,0.102 -0.599,0.486 -0.497,0.862l0.363,1.357c0.085,0.316 0.368,0.522 0.681,0.522c0.058,0 0.121,-0.005 0.181,-0.022c0.374,-0.102 0.599,-0.489 0.497,-0.862l-0.363,-1.36c-0.077,-0.28 -0.313,-0.478 -0.582,-0.514Zm7.63,0c-0.272,0.036 -0.508,0.233 -0.582,0.514l-0.365,1.36c-0.099,0.374 0.124,0.761 0.497,0.862c0.063,0.014 0.124,0.022 0.184,0.022c0.31,0 0.596,-0.206 0.678,-0.522l0.365,-1.357c0.099,-0.376 -0.124,-0.761 -0.497,-0.862c-0.096,-0.025 -0.19,-0.03 -0.28,-0.016Zm-11.461,1.508c-0.091,0.011 -0.179,0.041 -0.264,0.091c-0.338,0.192 -0.45,0.623 -0.255,0.961l0.703,1.214c0.129,0.228 0.365,0.352 0.607,0.352c0.121,0 0.242,-0.027 0.352,-0.091c0.338,-0.195 0.45,-0.626 0.255,-0.964l-0.703,-1.214c-0.143,-0.253 -0.423,-0.382 -0.695,-0.349Zm15.293,0.003c-0.275,-0.036 -0.552,0.093 -0.695,0.346l-0.703,1.217c-0.195,0.335 -0.082,0.766 0.255,0.961c0.11,0.063 0.231,0.093 0.352,0.093c0.242,0 0.478,-0.126 0.607,-0.352l0.703,-1.217c0.195,-0.338 0.08,-0.766 -0.255,-0.961c-0.085,-0.049 -0.173,-0.077 -0.264,-0.088Zm-7.668,4.296c-5.029,0 -9.119,4.09 -9.119,9.119c0,2.395 1.241,4.134 2.34,5.666c0.967,1.351 1.879,2.628 1.879,4.202l0,1.404c0,2.714 2.208,4.922 4.922,4.922c2.714,0 4.922,-2.208 4.922,-4.922l0,-1.406c0,-1.574 0.904,-2.848 1.859,-4.2c1.088,-1.535 2.315,-3.274 2.315,-5.666c0,-5.029 -4.09,-9.119 -9.119,-9.119Zm0,1.406c4.252,0 7.712,3.461 7.712,7.712c0,1.947 -0.997,3.359 -2.054,4.853c-0.92,1.294 -1.862,2.628 -2.076,4.309l-7.119,0c-0.217,-1.681 -1.173,-3.016 -2.098,-4.315c-1.068,-1.491 -2.076,-2.903 -2.076,-4.848c0,-4.252 3.461,-7.712 7.712,-7.712Zm-2.791,7.031c-0.179,0 -0.36,0.069 -0.497,0.206c-0.275,0.275 -0.275,0.72 0,0.994l1.406,1.406c0.137,0.137 0.316,0.206 0.497,0.206c0.181,0 0.36,-0.069 0.497,-0.206c0.275,-0.275 0.275,-0.72 0,-0.994l-1.406,-1.406c-0.137,-0.137 -0.319,-0.206 -0.497,-0.206Zm5.625,0c-0.179,0 -0.36,0.069 -0.497,0.206l-2.812,2.812c-0.132,0.132 -0.206,0.31 -0.206,0.497l0,4.219c0,0.387 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.316 0.703,-0.703l0,-3.928l2.607,-2.607c0.275,-0.275 0.275,-0.72 0,-0.994c-0.137,-0.137 -0.319,-0.206 -0.497,-0.206Zm0.703,11.25l0,0.703c0,1.939 -1.577,3.516 -3.516,3.516c-1.939,0 -3.516,-1.577 -3.516,-3.516l0,-0.7l7.031,-0.003Z" style="fill:#1ab69d;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Intranet</h5>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-secondary-style  fondo-transparente" href="{{ route('biblioteca-virtual') }}" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M22.5,1.406c-1.807,0.008 -3.581,0.493 -5.14,1.406c-2.595,0.098 -4.408,1.941 -4.704,4.852c-0.13,1.311 -0.099,2.634 0.092,3.937c0.038,0.233 0.059,0.468 0.063,0.703c0,0.131 -0.021,0.263 -0.063,0.394c-0.104,0.003 -0.209,0.016 -0.31,0.041c-1.16,0.309 -1.645,2.005 -1.125,3.945c0.227,0.84 0.601,1.548 1.046,2.061c-1.903,-0.284 -4.124,-0.466 -6.735,-0.466c-0.389,0 -0.703,0.315 -0.703,0.703l0,18.281c0,0.388 0.314,0.703 0.703,0.703c7.822,0 12.042,1.647 14.062,2.818c0.003,0.773 0.633,1.401 1.406,1.401l2.812,0c0.776,0 1.406,-0.631 1.406,-1.406l0,-0.014c2.008,-1.17 6.205,-2.799 14.062,-2.799c0.389,0 0.703,-0.315 0.703,-0.703l0,-18.281c0,-0.388 -0.314,-0.703 -0.703,-0.703c-2.613,0 -4.836,0.181 -6.74,0.466c0.442,-0.515 0.811,-1.228 1.031,-2.061c0.52,-1.934 -0.001,-3.629 -1.126,-3.945c-0.099,-0.025 -0.2,-0.038 -0.302,-0.041c-0.121,-0.829 -0.337,-1.641 -0.647,-2.42l0,-0.077c0.333,0.04 0.66,0.125 0.971,0.253c0.359,0.149 0.77,-0.02 0.919,-0.379c0.056,-0.134 0.068,-0.281 0.037,-0.422c-1.174,-5.147 -4.999,-8.248 -10.315,-8.248l-0.703,-0Zm0,1.406l0.703,0c4.268,0 7.348,2.18 8.613,6.033c-0.473,-0.092 -0.964,0.032 -1.336,0.338c-0.405,0.441 -0.487,1.089 -0.203,1.616c0.375,0.91 0.589,1.879 0.633,2.862c0.02,0.388 0.35,0.687 0.737,0.667c0.122,-0.006 0.241,-0.044 0.343,-0.111c0.056,-0.042 0.122,-0.072 0.191,-0.085c0.169,0.056 0.478,0.914 0.126,2.215c-0.352,1.301 -1.013,1.842 -1.217,1.842c-0.323,-0.013 -0.613,0.197 -0.703,0.507c-0.048,0.167 -0.104,0.333 -0.159,0.5c-2.639,0.601 -4.444,1.398 -5.629,2.089c-0.206,-0.118 -0.44,-0.191 -0.694,-0.191l-2.812,0c-0.255,0 -0.49,0.073 -0.696,0.192c-1.19,-0.694 -2.998,-1.495 -5.659,-2.098c-0.056,-0.162 -0.121,-0.323 -0.169,-0.485c-0.086,-0.297 -0.357,-0.503 -0.667,-0.505l-0.014,0c-0.204,0 -0.872,-0.549 -1.217,-1.843c-0.345,-1.294 -0.035,-2.173 0.126,-2.215c0.07,0.012 0.134,0.042 0.19,0.085c0.329,0.206 0.764,0.107 0.97,-0.222c0.064,-0.103 0.101,-0.22 0.107,-0.341c0.017,-0.363 0.057,-0.724 0.119,-1.082c0.037,-0.385 0.018,-0.774 -0.056,-1.154c-0.168,-1.2 -0.189,-2.416 -0.063,-3.621c0.217,-2.243 1.538,-3.586 3.514,-3.586c0.152,0 0.3,-0.049 0.422,-0.14c1.352,-0.835 2.911,-1.273 4.5,-1.266Zm-4.098,4.307c-0.415,0.038 -0.807,0.259 -1.049,0.629l-1.125,1.708c-0.208,0.328 -0.111,0.763 0.217,0.971c0.32,0.203 0.743,0.117 0.957,-0.196l1.125,-1.71l1.104,0.536c2.014,0.977 4.223,1.487 6.461,1.49l1.794,0c0.388,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.315,-0.703 -0.703,-0.703l-1.794,0c-2.027,-0.003 -4.027,-0.465 -5.85,-1.35l-1.096,-0.534c-0.239,-0.117 -0.496,-0.16 -0.744,-0.137Zm20.27,12.572l0,16.875c-6.876,0.086 -11.015,1.419 -13.359,2.609l0,-16.676c0,-0.003 -0.001,-0.006 -0.001,-0.01c1.945,-1.135 5.945,-2.704 13.361,-2.799Zm-32.344,0.001c7.38,0.096 11.401,1.679 13.359,2.817l0,16.674c-2.343,-1.192 -6.467,-2.531 -13.359,-2.616l-0,-16.875Zm2.109,2.807c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm12.656,0l2.812,0l0.001,18.281l-2.814,0l0,-18.281Zm14.062,0c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm-26.719,3.516c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm26.719,0c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm-26.719,3.516c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm26.719,0c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm-26.719,3.516c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Zm26.719,0c-0.389,0 -0.703,0.315 -0.703,0.703c0,0.388 0.314,0.703 0.703,0.703l1.406,0c0.389,0 0.703,-0.315 0.703,-0.703c0,-0.388 -0.314,-0.703 -0.703,-0.703l-1.406,0Z" style="fill:#ee4a62;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Biblioteca Virtual</h5>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-extra01-style fondo-transparente" href="https://repositorio.uprit.edu.pe/" target="_blank" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M27.422,1.406c-1.162,0 -2.109,0.948 -2.109,2.109l0,0.832c-0.22,-0.08 -0.456,-0.129 -0.703,-0.129l-5.625,0c-1.162,0 -2.109,0.948 -2.109,2.109l0,2.571c-0.154,-0.088 -0.313,-0.165 -0.494,-0.211l-4.076,-1.093c-0.541,-0.143 -1.11,-0.071 -1.599,0.211c-0.486,0.28 -0.838,0.736 -0.983,1.28l-5.098,19.017c-0.299,1.126 0.368,2.282 1.494,2.585l0.934,0.25l-4.944,0c-1.162,0 -2.109,0.948 -2.109,2.109l0,4.219c0,1.162 0.948,2.109 2.109,2.109l3.516,0l0,3.516c0,1.162 0.948,2.109 2.109,2.109c1.162,0 2.109,-0.948 2.109,-2.109l0,-3.516l25.312,0l0,3.516c0,1.162 0.948,2.109 2.109,2.109c1.162,0 2.109,-0.948 2.109,-2.109l0,-3.516l3.516,0c1.162,0 2.109,-0.948 2.109,-2.109l0,-4.219c0,-1.162 -0.948,-2.109 -2.109,-2.109l-2.109,0l0,-20.391c0,-1.162 -0.948,-2.109 -2.109,-2.109l-2.812,0c-0.247,0 -0.483,0.049 -0.703,0.129l0,-5.051c0,-1.162 -0.948,-2.109 -2.109,-2.109l-5.625,0Zm0,1.406l5.625,0c0.387,0 0.703,0.316 0.703,0.703l0,27.422l-7.031,0l0,-27.422c0,-0.387 0.316,-0.703 0.703,-0.703Zm-8.438,2.812l5.625,0c0.387,0 0.703,0.316 0.703,0.703l0,24.609l-7.031,0l0,-24.609c0,-0.387 0.316,-0.703 0.703,-0.703Zm9.844,0c-0.39,0 -0.703,0.313 -0.703,0.703c0,0.39 0.313,0.703 0.703,0.703l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0Zm-8.438,2.812c-0.39,0 -0.703,0.313 -0.703,0.703c0,0.39 0.313,0.703 0.703,0.703l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0Zm-8.633,0.492c0.063,0 0.124,0.008 0.184,0.025l4.076,1.09c0.374,0.102 0.599,0.489 0.497,0.865l-5.098,19.015c-0.047,0.181 -0.165,0.332 -0.327,0.428c-0.162,0.093 -0.352,0.118 -0.533,0.069l-4.076,-1.09c-0.374,-0.102 -0.596,-0.489 -0.494,-0.865l5.095,-19.015c0.047,-0.181 0.165,-0.332 0.327,-0.428c0.107,-0.06 0.228,-0.093 0.349,-0.093Zm24.101,0.915l2.812,0c0.387,0 0.703,0.316 0.703,0.703l0,20.391l-4.219,0l0,-1.406l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0l0,-14.062l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0l0,-2.109c0,-0.387 0.316,-0.703 0.703,-0.703Zm-23.882,0.634c-0.269,0.036 -0.508,0.233 -0.582,0.514c-0.102,0.374 0.124,0.761 0.497,0.862l2.719,0.725c0.06,0.016 0.121,0.025 0.181,0.025c0.31,0 0.596,-0.206 0.678,-0.519c0.102,-0.376 -0.124,-0.761 -0.497,-0.862l-2.716,-0.728c-0.093,-0.025 -0.19,-0.03 -0.28,-0.016Zm4.897,4.518l0,15.941l-4.406,0c0.135,-0.195 0.244,-0.412 0.308,-0.648l4.098,-15.293Zm-9.261,11.78c-0.272,0.038 -0.511,0.233 -0.585,0.514c-0.102,0.376 0.124,0.761 0.497,0.862l2.716,0.728c0.06,0.016 0.121,0.025 0.184,0.025c0.31,0 0.596,-0.209 0.678,-0.522c0.102,-0.374 -0.124,-0.761 -0.497,-0.862l-2.719,-0.725c-0.093,-0.027 -0.187,-0.033 -0.275,-0.019Zm12.777,1.349c-0.39,0 -0.703,0.313 -0.703,0.703c0,0.39 0.313,0.703 0.703,0.703l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0Zm8.438,0c-0.39,0 -0.703,0.313 -0.703,0.703c0,0.39 0.313,0.703 0.703,0.703l2.812,0c0.39,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.313,-0.703 -0.703,-0.703l-2.812,0Zm-26.719,4.219l40.781,0c0.387,0 0.703,0.316 0.703,0.703l0,4.219c0,0.387 -0.316,0.703 -0.703,0.703l-40.781,0c-0.387,0 -0.703,-0.316 -0.703,-0.703l0,-4.219c0,-0.387 0.316,-0.703 0.703,-0.703Zm2.812,1.406c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm3.516,0c-0.423,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.28,0.703 0.703,0.703c0.423,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.28,-0.703 -0.703,-0.703Zm-33.047,5.625l1.406,0l0,3.516c0,0.387 -0.316,0.703 -0.703,0.703c-0.387,0 -0.703,-0.316 -0.703,-0.703l0,-3.516Zm29.531,0l1.406,0l0,3.516c0,0.387 -0.316,0.703 -0.703,0.703c-0.387,0 -0.703,-0.316 -0.703,-0.703l0,-3.516Z" style="fill:#0ecd73;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Repositorio - ALICIA</h5>
                    </div>
                </a>
            </div>

            <!-- <div class="col-lg-4 col-md-6" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-tertiary-style fondo-transparente" href="course-one.html" target="_blank" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M18.331,2.812c-0.706,0 -1.365,0.352 -1.755,0.939l-2.186,3.279l-12.28,0c-1.165,0 -2.109,0.945 -2.109,2.109l0,6.891c0,1.143 0.544,2.156 1.406,2.802l0,17.729c0,1.555 1.258,2.812 2.812,2.812l36.562,0c1.555,0 2.812,-1.258 2.812,-2.812l0,-17.729c0.862,-0.645 1.406,-1.659 1.406,-2.802l0,-6.891c0,-1.165 -0.945,-2.109 -2.109,-2.109l-12.28,0l-2.186,-3.279c-0.39,-0.588 -1.049,-0.939 -1.755,-0.939l-8.339,0Zm0,1.406l8.339,0c0.236,0 0.453,0.118 0.585,0.313l1.664,2.499l-12.838,0l1.664,-2.499c0.132,-0.195 0.349,-0.313 0.585,-0.313Zm-16.221,4.219l40.781,0c0.387,0 0.703,0.316 0.703,0.703l0,0.703c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703l0,3.376c0,0.994 -0.676,1.84 -1.645,2.06l-16.636,3.755l0,-0.049c0,-0.775 -0.632,-1.406 -1.406,-1.406l-2.812,0c-0.775,0 -1.406,0.632 -1.406,1.406l0,0.049l-16.636,-3.755c-0.97,-0.22 -1.645,-1.066 -1.645,-2.06l0,-3.376c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703l0,-0.703c0,-0.387 0.316,-0.703 0.703,-0.703Zm2.812,1.406c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm3.516,0c-0.387,0 -0.703,0.313 -0.703,0.703l0,1.406c0,0.39 0.316,0.703 0.703,0.703c0.387,0 0.703,-0.313 0.703,-0.703l0,-1.406c0,-0.39 -0.316,-0.703 -0.703,-0.703Zm2.109,9.635l0,17.084c0,0.777 -0.629,1.406 -1.406,1.406l-36.562,0c-0.777,0 -1.406,-0.629 -1.406,-1.406l0,-17.084l16.875,3.812l0,2.725c0,0.777 0.629,1.406 1.406,1.406l2.812,0c0.777,0 1.406,-0.629 1.406,-1.406l0,-2.727l16.875,-3.81Zm-21.094,2.318l2.812,0l0,4.219l-2.812,0l0,-4.219Zm-16.172,11.953c-0.387,0 -0.703,0.313 -0.703,0.703c0,0.39 0.316,0.703 0.703,0.703l29.531,0c0.387,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.316,-0.703 -0.703,-0.703l-29.531,0Zm32.344,0c-0.387,0 -0.703,0.313 -0.703,0.703c0,0.39 0.316,0.703 0.703,0.703l2.812,0c0.387,0 0.703,-0.313 0.703,-0.703c0,-0.39 -0.316,-0.703 -0.703,-0.703l-2.812,0Z" style="fill:#f8b81f;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Bolsa de Trabajo</h5>
                    </div>
                </a>
            </div> -->

            <!-- <div class="col-lg-4 col-md-6" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-extra02-style fondo-transparente" href="course-one.html" target="_blank" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M22.5,1.736c-0.434,0 -0.868,0.132 -1.239,0.401l-18.982,13.749c-0.547,0.393 -0.873,1.033 -0.873,1.706l0,23.893c0,1.162 0.948,2.109 2.109,2.109l37.969,0c1.162,0 2.109,-0.948 2.109,-2.109l0,-23.893c0,-0.673 -0.327,-1.313 -0.871,-1.706l-18.984,-13.749c-0.371,-0.269 -0.805,-0.401 -1.239,-0.401Zm0,1.406c0.143,0 0.288,0.044 0.412,0.135l18.987,13.749c0.181,0.132 0.288,0.343 0.288,0.566l0,1.033l-5.625,4.073l0,-5.823c0,-0.775 -0.632,-1.406 -1.406,-1.406l-25.312,0c-0.775,0 -1.406,0.632 -1.406,1.406l0,5.823l-5.625,-4.073l0,-1.033c0,-0.222 0.107,-0.437 0.291,-0.569l18.982,-13.747c0.126,-0.091 0.272,-0.135 0.415,-0.135Zm-12.656,13.733l25.312,0l0,6.842l-11.832,8.569c-0.492,0.357 -1.156,0.357 -1.648,0l-5.746,-4.161l4.46,0c0.39,0 0.703,-0.316 0.703,-0.703c0,-0.387 -0.313,-0.703 -0.703,-0.703l-5.625,0c-0.192,0 -0.368,0.077 -0.494,0.203l-4.427,-3.205l0,-6.842Zm-7.031,3.485l18.037,13.063c0.494,0.357 1.071,0.536 1.651,0.536c0.58,0 1.156,-0.179 1.651,-0.536l18.037,-13.063l0,17.762l-11.624,-7.083c-0.332,-0.201 -0.764,-0.096 -0.967,0.236c-0.201,0.33 -0.096,0.764 0.233,0.967l9.745,5.935c-0.124,0.129 -0.201,0.302 -0.201,0.494l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.165l1.406,0.857l0,1.714c0,0.387 -0.316,0.703 -0.703,0.703l-37.969,0c-0.387,0 -0.703,-0.316 -0.703,-0.703l0,-1.714l1.406,-0.857l0,1.165c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.192 -0.077,-0.365 -0.203,-0.492l9.748,-5.938c0.33,-0.203 0.437,-0.637 0.233,-0.967c-0.201,-0.335 -0.634,-0.437 -0.967,-0.236l-11.624,7.083l0,-17.762Zm11.953,0.733c-0.39,0 -0.703,0.316 -0.703,0.703c0,0.387 0.313,0.703 0.703,0.703l2.812,0c0.39,0 0.703,-0.316 0.703,-0.703c0,-0.387 -0.313,-0.703 -0.703,-0.703l-2.812,0Zm5.625,0c-0.39,0 -0.703,0.316 -0.703,0.703c0,0.387 0.313,0.703 0.703,0.703l9.844,0c0.39,0 0.703,-0.316 0.703,-0.703c0,-0.387 -0.313,-0.703 -0.703,-0.703l-9.844,0Zm-5.625,2.812c-0.39,0 -0.703,0.316 -0.703,0.703c0,0.387 0.313,0.703 0.703,0.703l14.062,0c0.39,0 0.703,-0.316 0.703,-0.703c0,-0.387 -0.313,-0.703 -0.703,-0.703l-14.062,0Zm8.438,2.812c-0.39,0 -0.703,0.316 -0.703,0.703c0,0.387 0.313,0.703 0.703,0.703l3.516,0c0.39,0 0.703,-0.316 0.703,-0.703c0,-0.387 -0.313,-0.703 -0.703,-0.703l-3.516,0Zm-14.766,11.25c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Zm3.516,0c-0.39,0 -0.703,0.316 -0.703,0.703l0,1.406c0,0.387 0.313,0.703 0.703,0.703c0.39,0 0.703,-0.316 0.703,-0.703l0,-1.406c0,-0.387 -0.313,-0.703 -0.703,-0.703Z" style="fill:#8e56ff;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Correo Institucional</h5>
                    </div>
                </a>
            </div> -->

            <div class="col-lg-4 col-md-6" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                <a class="categorie-grid categorie-style-2 color-extra03-style fondo-transparente" href="https://moodle.uprit.edu.pe/login/index.php" target="_blank" rel="noopener noreferrer">
                    <div class="icon">
                        <svg width="44" height="100%" viewBox="0 0 45 45" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" xmlns:serif="http://www.serif.com/" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                            <path d="M4.922,4.922c-1.545,0 -2.812,1.267 -2.812,2.812l0,29.531c0,1.545 1.267,2.812 2.812,2.812l35.156,0c1.545,0 2.812,-1.267 2.812,-2.812l0,-29.531c0,-1.545 -1.267,-2.812 -2.812,-2.812l-35.156,0Zm0,1.406l35.156,0c0.785,0 1.406,0.621 1.406,1.406l0,29.531c0,0.785 -0.621,1.406 -1.406,1.406l-35.156,0c-0.785,0 -1.406,-0.621 -1.406,-1.406l0,-29.531c0,-0.785 0.621,-1.406 1.406,-1.406Zm2.109,2.812c-0.386,0 -0.703,0.317 -0.703,0.703l0,4.219c-0,0.003 -0,0.007 -0,0.01c0,0.386 0.317,0.703 0.703,0.703c0.386,0 0.703,-0.317 0.703,-0.703c0,-0.003 -0,-0.007 -0,-0.01l0,-3.516l29.531,0l0,23.906l-2.812,0l0,-2.109c-0,-0.386 -0.317,-0.703 -0.703,-0.703l-7.734,0c-0.386,0 -0.703,0.317 -0.703,0.703l0,2.109l-17.578,0l0,-12.656c0,-0.003 0,-0.007 0,-0.01c0,-0.386 -0.317,-0.703 -0.703,-0.703c-0.386,0 -0.703,0.317 -0.703,0.703c0,0.003 0,0.007 0,0.01l0,13.359c0,0.386 0.317,0.703 0.703,0.703l30.938,0c0.386,-0 0.703,-0.317 0.703,-0.703l0,-25.312c-0,-0.386 -0.317,-0.703 -0.703,-0.703l-30.938,0Zm4.922,2.627c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm3.516,0c-0.388,0 -0.703,0.315 -0.703,0.703l0,1.406c0,0.388 0.315,0.703 0.703,0.703c0.388,0 0.703,-0.315 0.703,-0.703l0,-1.406c0,-0.388 -0.315,-0.703 -0.703,-0.703Zm-26.027,4.395c-0.385,0.006 -0.697,0.328 -0.692,0.713l0,2.433c-0,0.003 -0,0.007 -0,0.01c0,0.386 0.317,0.703 0.703,0.703c0.386,0 0.703,-0.317 0.703,-0.703c0,-0.003 -0,-0.007 -0,-0.01l0,-2.433c0,-0.003 0,-0.006 0,-0.01c0,-0.386 -0.317,-0.703 -0.703,-0.703c-0.004,0 -0.007,0 -0.011,0Zm15.48,0.01c-1.113,0 -2.038,0.443 -2.635,1.115c-0.598,0.672 -0.88,1.541 -0.88,2.401c0,0.859 0.283,1.728 0.88,2.401c0.598,0.672 1.522,1.115 2.635,1.115c1.113,0 2.038,-0.443 2.635,-1.115c0.598,-0.672 0.88,-1.541 0.88,-2.401c0,-0.859 -0.283,-1.728 -0.88,-2.401c-0.598,-0.672 -1.522,-1.115 -2.635,-1.115Zm0,7.031c-1.904,0 -3.613,0.585 -4.878,1.445c-0.049,0.033 -0.093,0.069 -0.14,0.103c-0.367,-0.084 -0.767,-0.112 -1.156,-0.161c0.519,-0.151 0.986,-0.381 1.309,-0.744c0.493,-0.555 0.725,-1.268 0.725,-1.971c0,-0.703 -0.232,-1.416 -0.725,-1.971c-0.493,-0.555 -1.261,-0.92 -2.166,-0.92c-0.905,0 -1.672,0.365 -2.166,0.92c-0.493,0.555 -0.725,1.268 -0.725,1.971c0,0.703 0.232,1.416 0.725,1.971c0.317,0.357 0.774,0.586 1.281,0.739c-1.141,0.144 -2.195,0.475 -2.997,1.019c-1.011,0.687 -1.744,1.608 -1.744,2.681l0,1.247c0,0.386 0.317,0.703 0.703,0.703l23.906,0c0.386,-0 0.703,-0.317 0.703,-0.703l0,-1.247c0,-1.072 -0.733,-1.994 -1.744,-2.681c-0.801,-0.544 -1.856,-0.875 -2.997,-1.019c0.507,-0.153 0.964,-0.382 1.281,-0.739c0.493,-0.555 0.725,-1.268 0.725,-1.971c0,-0.703 -0.232,-1.416 -0.725,-1.971c-0.493,-0.555 -1.261,-0.92 -2.166,-0.92c-0.905,0 -1.672,0.365 -2.166,0.92c-0.493,0.555 -0.725,1.268 -0.725,1.971c0,0.703 0.232,1.416 0.725,1.971c0.322,0.363 0.789,0.593 1.307,0.744c-0.389,0.048 -0.788,0.077 -1.155,0.161c-0.047,-0.034 -0.091,-0.07 -0.14,-0.103c-1.265,-0.859 -2.974,-1.445 -4.878,-1.445Zm0,-5.625c0.762,0 1.244,0.26 1.583,0.643c0.34,0.382 0.526,0.92 0.526,1.467c0,0.547 -0.186,1.084 -0.526,1.467c-0.34,0.382 -0.822,0.643 -1.583,0.643c-0.762,0 -1.244,-0.26 -1.583,-0.643c-0.34,-0.382 -0.526,-0.92 -0.526,-1.467c0,-0.547 0.186,-1.084 0.526,-1.467c0.34,-0.382 0.822,-0.643 1.583,-0.643Zm-7.031,2.812c0.553,0 0.879,0.183 1.115,0.448c0.236,0.265 0.369,0.646 0.369,1.037c0,0.391 -0.134,0.772 -0.369,1.037c-0.236,0.265 -0.562,0.448 -1.115,0.448c-0.553,0 -0.879,-0.183 -1.115,-0.448c-0.236,-0.265 -0.369,-0.646 -0.369,-1.037c0,-0.391 0.134,-0.772 0.369,-1.037c0.236,-0.265 0.562,-0.448 1.115,-0.448Zm14.062,0c0.553,0 0.879,0.183 1.115,0.448c0.236,0.265 0.369,0.646 0.369,1.037c0,0.391 -0.134,0.772 -0.369,1.037c-0.236,0.265 -0.562,0.448 -1.115,0.448c-0.553,0 -0.879,-0.183 -1.115,-0.448c-0.236,-0.265 -0.369,-0.646 -0.369,-1.037c0,-0.391 0.134,-0.772 0.369,-1.037c0.236,-0.265 0.562,-0.448 1.115,-0.448Zm-7.031,4.219c1.612,0 3.067,0.509 4.087,1.202c1.02,0.693 1.538,1.56 1.538,2.116l0,0.901l-11.25,0l0,-0.901c0,-0.556 0.518,-1.423 1.538,-2.116c1.02,-0.693 2.475,-1.202 4.087,-1.202Zm-7.031,1.25c0.264,0 0.52,0.023 0.77,0.056c-0.478,0.611 -0.77,1.289 -0.77,2.012l0,0.901l-4.219,0l0,-0.544c0,-0.353 0.361,-0.997 1.127,-1.517c0.766,-0.52 1.87,-0.908 3.091,-0.908Zm14.062,0c1.221,0 2.325,0.387 3.091,0.908c0.766,0.52 1.127,1.165 1.127,1.517l0,0.544l-4.219,0l0,-0.901c0,-0.723 -0.293,-1.401 -0.77,-2.012c0.25,-0.033 0.507,-0.056 0.77,-0.056Zm-2.812,7.188l6.328,0l0,1.406l-6.328,0l0,-1.406Z" style="fill:#f92596;fill-rule:nonzero;" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5 class="title letra-blanca">Aula Virtual</h5>
                    </div>
                </a>
            </div>


        </div>
    </div>
</div>
<div class="edu-blog-area blog-area-3 edu-section-gap">
    <div class="container">
        <div class="section-title section-center" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
            <span class="pre-title">ARTÍCULOS Y NOTICIAS</span>
            <h2 class="title">Ideas que Transforman el Futuro</h2>
            <span class="shape-line"><i class="icon-19"></i></span>
        </div>
        <div class="row g-5 row--45">
            @if($noticias->isNotEmpty())
            @php
                $principal = $noticias->first();
                $noticiasLaterales = $noticias->skip(1);
            @endphp
            <!-- Start Blog Grid  -->
            <div class="col-lg-6 col-12 blog-left" data-sal-delay="50" data-sal="slide-up" data-sal-duration="800">
                <div class="edu-blog blog-style-2 first-large-blog">
                    <div class="inner">
                        <div class="thumbnail">
                            <a href="{{route('web.detallenoticia',$principal->id)}}">
                                <img src="{{ asset('noticias_imagenes/' . $principal->imagen) }}" alt="Blog Images">
                            </a>
                        </div>
                        <div class="content">
                            <div class="blog-date">
                                <span class="day">{{ \Carbon\Carbon::parse($principal->fecha)->format('d') }}</span>
                                <span class="month">{{ strtoupper(\Carbon\Carbon::parse($principal->fecha)->format('M')) }}</span>
                            </div>
                            <div class="category-wrap">
                                <a href="{{ route('web.noticias', $principal->categoria_id) }}" class="blog-category">{{$principal->categoriaNoticia->nombre}}</a>
                            </div>
                            <h4 class="title"><a href="{{route('web.detallenoticia',$principal->id)}}">{{$principal->titulo}}</a></h4>
                            <div class="blog-fecha">
                                <i class="icon-27"></i>
                                <span>{{ ucfirst(\Carbon\Carbon::parse($principal->fecha)->locale('es')->translatedFormat('d F, Y')) }}</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 blog-right" data-sal-delay="100" data-sal="slide-up" data-sal-duration="800">
                @foreach($noticiasLaterales as $noticia)
                <div class="edu-blog blog-style-2">
                    <div class="inner">
                        <div class="thumbnail">
                            <a href="{{route('web.detallenoticia',$noticia->id)}}">
                                <img src="{{ asset('noticias_imagenes/' . $noticia->imagen) }}" style="width: 240px;" alt="Blog Images" loading="lazy" decoding="async">
                            </a>
                            <div class="blog-date">
                                <span class="day">{{ \Carbon\Carbon::parse($noticia->fecha)->format('d') }}</span>
                                <span class="month">{{ strtoupper(\Carbon\Carbon::parse($noticia->fecha)->format('M')) }}</span>
                            </div>
                        </div>
                        <div class="content">
                            <div class="category-wrap">
                                <a href="{{ route('web.noticias', $noticia->categoria_id) }}" class="blog-category">{{$noticia->categoriaNoticia->nombre}}</a>
                            </div>
                            <h5 class="title"><a href="{{route('web.detallenoticia',$noticia->id)}}">{{$noticia->titulo}}</a></h5>
                            <div class="blog-fecha">
                                <i class="icon-27"></i>
                                <span>{{ ucfirst(\Carbon\Carbon::parse($noticia->fecha)->locale('es')->translatedFormat('d F, Y')) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            @endif
        </div>
    </div>
</div>
<div class="testimonial-area-5 gap-lg-bottom-equal">
    <div class="container">
        <div class="row g-lg-5 align-items-center">
            <div class="col-lg-5">
                <div class="testimonial-heading-area">
                    <div class="section-title section-left" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                        <span class="pre-title">NUESTRA COMUNIDAD</span>
                        <h2 class="title">Voces que Inspiran el Mañana</h2>
                        <span class="shape-line"><i class="icon-19"></i></span>
                        <p>Conoce las experiencias y trayectorias de quienes eligieron una educación de alto rendimiento para alcanzar sus metas profesionales más ambiciosas.</p>

                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="swiper-testimonial-slider-wrapper swiper testimonial-coverflow">
                    <div class="swiper-wrapper">
                        @foreach($testimonios as $testimonio)
                        <div class="swiper-slide">
                            <div class="testimonial-grid">
                                <div class="thumbnail">
                                    @if($testimonio->imagen)
                                    <img src="{{ asset('testimonios_imagenes/' . $testimonio->imagen) }}" alt="Testimonial" width="120" height="120" loading="lazy" decoding="async">
                                    @endif
                                    <span class="qoute-icon"><i class="icon-26"></i></span>

                                </div>
                                <div class="content">
                                    <p>{{$testimonio->comentario}}</p>
                                    <div class="rating-icon">
                                        @for($i = 1; $i <= 5; $i++)

                                            @if($i <=$testimonio->calificacion)
                                            <i class="icon-23"></i>
                                            @else
                                            <i class="icon-23 empty"></i>
                                            @endif

                                            @endfor
                                    </div>
                                    <h5 class="title">{{$testimonio->nombre}}</h5>
                                    <span class="subtitle">{{$testimonio->profesion}}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-area-9">
    <div class="features-wrapper">
        <div class="feature-wrap">
            <div class="features-track">
                @include('web.partials.marquesina-track', ['marquesinaIconHome' => true])
            </div>
        </div>
    </div>
</div>
<div class="edu-faq-area faq-style-8 business-faq uni-click">
    <div class="container  edublink-animated-shape">
        <div class="section-title section-center" data-sal-delay="50" data-sal="slide-up" data-sal-duration="1000">
            <span class="pre-title letra-blanca">PREGUNTAS FRECUENTES</span>
            <h2 class="title letra-blanca">Todo lo que Necesitas Saber</h2>
            <span class="shape-line rojo-claro"><i class="icon-19"></i></span>
            <p class="letra-blanca">Despeja tus dudas y conoce a fondo por qué somos la opción líder en formación profesional. Información precisa para tu próxima gran decisión. </p>
        </div>
        <div class="row g-5 row--45">
            <div class="col-lg-6">
                <div class="edu-faq-content" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <div class="faq-accordion" id="faq-accordion">
                        <div class="accordion">
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
                                        ¿UPRIT está licenciada por SUNEDU?
                                    </button>
                                </h5>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Sí, UPRIT cuenta con el licenciamiento oficial otorgado por SUNEDU bajo el modelo 2020, lo que garantiza altos estándares de calidad académica y gestión institucional.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false">
                                        ¿Qué modalidades de estudio ofrece UPRIT?
                                    </button>
                                </h5>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Ofrecemos programas en modalidad Presencial, Semipresencial y A Distancia, adaptados a las necesidades de los estudiantes y las exigencias del entorno actual.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false">
                                        ¿Los títulos y grados otorgados por UPRIT tienen validez nacional e internacional?
                                    </button>
                                </h5>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Sí, los títulos y grados tienen validez oficial en todo el Perú. Además, brindamos programas y convenios con enfoque internacional para potenciar tu perfil global.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false">
                                        ¿Qué carreras se imparten en UPRIT?
                                    </button>
                                </h5>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Actualmente ofrecemos programas de Pregrado, Segunda Especialidad, Posgrado - Maestrías y Posgrado - Doctorados en áreas como ingeniería, administración, derecho, educación, entre otros.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="edu-faq-content" data-sal-delay="150" data-sal="slide-up" data-sal-duration="800">
                    <div class="faq-accordion" id="faq-accordion2">
                        <div class="accordion">
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false">
                                        ¿Qué es el Sistema STA de titulación automática?
                                    </button>
                                </h5>
                                <div id="collapseFive" class="accordion-collapse collapse " data-bs-parent="#faq-accordion2">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Es nuestro Sistema de Titulación Acelerada (STA), que permite al estudiante egresar con el grado de bachiller automáticamente y con la tesis desarrollada al finalizar su carrera.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false">
                                        ¿UPRIT ofrece bolsa de trabajo o pasantías?
                                    </button>
                                </h5>
                                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faq-accordion2">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Sí. UPRIT cuenta con convenios y una bolsa de trabajo que conecta a nuestros estudiantes y egresados con oportunidades laborales y de prácticas preprofesionales en empresas e instituciones aliadas.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false">
                                        ¿Puedo estudiar en UPRIT si trabajo o tengo poco tiempo?
                                    </button>
                                </h5>
                                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#faq-accordion2">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Claro. Nuestras metodologías activas y horarios flexibles están diseñados para adaptarse a estudiantes que trabajan o tienen otras responsabilidades.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed letra-blanca" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false">
                                        ¿Qué beneficios ofrece UPRIT frente a otras universidades?
                                    </button>
                                </h5>
                                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#faq-accordion2">
                                    <div class="accordion-body">
                                        <p class="letra-blanca">Ofrecemos certificaciones Blockchain, metodologías prácticas como L4P, docentes con experiencia real, infraestructura moderna, y un enfoque 100% en la empleabilidad del estudiante.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="shape-group">
            <li class="shape-1" data-sal-delay="200" data-sal="fade" data-sal-duration="1000">
                <img class="d-block-shape-light" data-depth="2" src="{{asset('web/assets/images/others/map-shape-3.png')}}" alt="" width="600" height="400" loading="lazy" decoding="async">
                <img class="d-none-shape-dark" data-depth="2" src="{{asset('web/assets/images/others/dark-map-2-shape-3.png')}}" alt="" width="600" height="400" loading="lazy" decoding="async">
            </li>
        </ul>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Vivus === 'undefined') {
            return;
        }

        document.querySelectorAll('.features-area-3 .feature-icon').forEach(function (svg) {
            new Vivus(svg, { duration: 80 });
        });

        document.querySelectorAll('.features-area-3 .edublink-svg-animate').forEach(function (box) {
            box.addEventListener('mouseenter', function () {
                var svg = this.querySelector('.feature-icon');
                if (svg) {
                    new Vivus(svg, { duration: 50 });
                }
            });
        });
    });

</script>
@endsection

@push('after_app_scripts')
<script>
(function () {
    function loadAndPlayHeroVideo(slide) {
        if (!slide) {
            return;
        }

        var video = slide.querySelector('.slider-video');
        if (!video) {
            return;
        }

        var source = video.querySelector('source');
        if (source && source.dataset.src && !source.getAttribute('src')) {
            source.src = source.dataset.src;
            video.load();
        } else if (video.paused && video.readyState < 2 && source && source.getAttribute('src')) {
            video.load();
        }

        var tryPlay = function () {
            video.play().catch(function () {});
        };

        if (video.readyState >= 2) {
            tryPlay();
        } else {
            video.addEventListener('canplay', tryPlay, { once: true });
        }
    }

    function syncHeroSlideVideo(swiper) {
        if (!swiper || !swiper.slides || !swiper.slides.length) {
            return;
        }

        var activeIndex = swiper.activeIndex;

        swiper.slides.forEach(function (slide, index) {
            var video = slide.querySelector('.slider-video');
            if (!video) {
                return;
            }

            if (index === activeIndex) {
                loadAndPlayHeroVideo(slide);
            } else {
                video.pause();
            }
        });
    }

    function bindHeroVideoSync() {
        var heroEl = document.querySelector('.university-activator.swiper-principal');
        if (!heroEl) {
            return true;
        }

        var swiper = heroEl.swiper;

        if (!swiper) {
            return false;
        }

        if (swiper.__upritHeroVideoBound) {
            return true;
        }

        swiper.__upritHeroVideoBound = true;
        syncHeroSlideVideo(swiper);
        swiper.on('slideChangeTransitionEnd', function () {
            syncHeroSlideVideo(swiper);
        });

        return true;
    }

    function applyCareerSlideBackground(slide) {
        if (!slide) {
            return;
        }

        var bg = slide.querySelector('.slide-image[data-bg-lazy]:not([data-bg-loaded])');
        if (!bg || !bg.dataset.bgLazy) {
            return;
        }

        bg.style.backgroundImage = "url('" + bg.dataset.bgLazy + "')";
        bg.style.backgroundPosition = 'center';
        bg.style.backgroundSize = 'cover';
        bg.dataset.bgLoaded = '1';
    }

    function bindCareerLazyBackgrounds() {
        var careerEl = document.querySelector('.health-slider-main');
        if (!careerEl) {
            return true;
        }

        var careerSwiper = careerEl.swiper;

        if (!careerSwiper) {
            return false;
        }

        if (careerSwiper.__upritCareerBgBound) {
            return true;
        }

        careerSwiper.__upritCareerBgBound = true;
        applyCareerSlideBackground(careerSwiper.slides[careerSwiper.activeIndex]);
        careerSwiper.on('slideChange', function () {
            applyCareerSlideBackground(careerSwiper.slides[careerSwiper.activeIndex]);
        });

        return true;
    }

    var homeSwiperInitAttempts = 0;

    function initHomeSwiperHelpers() {
        homeSwiperInitAttempts += 1;
        var heroReady = bindHeroVideoSync();
        var careerReady = bindCareerLazyBackgrounds();

        if ((!heroReady || !careerReady) && homeSwiperInitAttempts < 120) {
            window.requestAnimationFrame(initHomeSwiperHelpers);
        }
    }

    initHomeSwiperHelpers();
})();
</script>
@endpush
