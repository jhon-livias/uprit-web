@extends('web.layouts.principal')
@section('content')

@include('web.partials.breadcrumb')

<section class="quienes-somos-area py-5">
    <div class="container">
        <!-- Bloque 1: Historia -->
        <div class="row mb-5 align-items-center">
            <div class="col-lg-6">
                <div class="about-content">
                    <h2 class="title">Nuestra Historia</h2>
                    <p class="description">
                        La Universidad Privada de Trujillo (UPRIT) nace con el firme propósito de transformar
                        la educación superior en el Perú, formando profesionales íntegros y competitivos que
                        aporten al desarrollo de nuestra región y país.
                    </p>
                    <p class="description">
                        Desde nuestros inicios, nos hemos comprometido con la excelencia académica, la
                        innovación tecnológica y la responsabilidad social.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0 text-center">
                <img src="{{ asset('admin/demo/blo.avif') }}" alt="Historia UPRIT" class="img-fluid rounded" style="max-height: 250px;">
            </div>
        </div>

        <!-- Bloque 2: Misión y Visión -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <article class="posgrado-mvv-card posgrado-mvv-card--mision h-100">
                    <div class="posgrado-mvv-card__head">
                        <span class="posgrado-mvv-card__icon" aria-hidden="true">
                            <iconify-icon icon="mdi:target"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="posgrado-mvv-card__title">Misión</h3>
                            <p class="posgrado-mvv-card__subtitle">Nuestro propósito institucional</p>
                        </div>
                    </div>
                    <div class="posgrado-mvv-card__body">
                        <p>La Universidad Privada de Trujillo brinda una formación profesional integral y humanista de excelencia, generando conocimiento científico tecnológico que contribuye al desarrollo armónico y sostenible de la sociedad, abordando los problemas, retos y desafíos sociales, económicos, culturales, y ambientales que la aquejan con un alto espíritu de responsabilidad social y ética.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="posgrado-mvv-card posgrado-mvv-card--vision h-100">
                    <div class="posgrado-mvv-card__head">
                        <span class="posgrado-mvv-card__icon" aria-hidden="true">
                            <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="posgrado-mvv-card__title">Visión</h3>
                            <p class="posgrado-mvv-card__subtitle">Horizonte al 2027</p>
                        </div>
                    </div>
                    <div class="posgrado-mvv-card__body">
                        <p>Al 2027 nuestra universidad está integrada al mundo, reconocida por su aporte significativo al desarrollo humano, al responder a las demandas, retos y desafíos del entorno, favoreciendo con ello la competitividad y la sostenibilidad a través de la excelencia de sus egresados y la investigación e innovación actuando con un alto sentido de responsabilidad social y ética.</p>
                    </div>
                </article>
            </div>
        </div>

        <!-- Bloque 3: Valores institucionales -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h2 class="title">Valores institucionales</h2>
            </div>
            <div class="col-12">
                <div class="d-grid gap-4">
                    <article class="posgrado-mvv-card">
                        <div class="posgrado-mvv-card__head">
                            <span class="posgrado-mvv-card__icon" aria-hidden="true">
                                <iconify-icon icon="mdi:scale-balance"></iconify-icon>
                            </span>
                            <h3 class="posgrado-mvv-card__title">Conducta ética</h3>
                        </div>
                        <div class="posgrado-mvv-card__body">
                            <p>Se privilegia la actuación de acuerdo con los valores morales y las buenas costumbres de la sociedad, para convivir en respeto, paz y armonía, buscando el bien común, desde una perspectiva de justicia social, tolerancia, solidaridad en beneficio de los más necesitados o desprotegidos y con igualdad de oportunidades ante la ley. El profesional UPRIT actúa verazmente y con auténtica justicia, destacando por su desenvolvimiento ético y la idoneidad en el servicio que brinda a la sociedad sin distingo de color, raza, credo, etnia, género, condición socioeconómica o ideología.</p>
                        </div>
                    </article>
                    <article class="posgrado-mvv-card">
                        <div class="posgrado-mvv-card__head">
                            <span class="posgrado-mvv-card__icon" aria-hidden="true">
                                <iconify-icon icon="mdi:handshake-outline"></iconify-icon>
                            </span>
                            <h3 class="posgrado-mvv-card__title">Trabajo colaborativo y vocación de servicio</h3>
                        </div>
                        <div class="posgrado-mvv-card__body">
                            <p>Todos los miembros de la comunidad universitaria son cooperadores, destacan por su interés de cambiar positivamente el entorno, en armonía con el medio y los demás. La cooperación (alta colaboración y concordancia) es el esfuerzo coordinado e integrado en pos de la potenciación de resultados comunes en beneficio de los demás, con espíritu de servicio, preocupación por el entorno y respeto al medio ambiente.</p>
                        </div>
                    </article>
                    <article class="posgrado-mvv-card">
                        <div class="posgrado-mvv-card__head">
                            <span class="posgrado-mvv-card__icon" aria-hidden="true">
                                <iconify-icon icon="mdi:account-tie-outline"></iconify-icon>
                            </span>
                            <h3 class="posgrado-mvv-card__title">Liderazgo y proactividad</h3>
                        </div>
                        <div class="posgrado-mvv-card__body">
                            <p>Condición indispensable del profesional UPRIT que incluye la diligencia, entrega y solicitud por el trabajo, que va de la mano con un espíritu elevado de proactividad, estando listos para ofrecer un servicio de calidad y excelencia, anticipando los riesgos y las medidas para mitigarlos. Buscamos un liderazgo que desencadene los talentos potenciales de cada uno de los colaboradores, favorable para la creatividad y la innovación. Formamos líderes que tienen la habilidad de guiar, enseñar e influir en otros para una visión que transforma la realidad y genera el compromiso de todos.</p>
                        </div>
                    </article>
                    <article class="posgrado-mvv-card">
                        <div class="posgrado-mvv-card__head">
                            <span class="posgrado-mvv-card__icon" aria-hidden="true">
                                <iconify-icon icon="mdi:lightbulb-on-outline"></iconify-icon>
                            </span>
                            <h3 class="posgrado-mvv-card__title">Innovación y creatividad</h3>
                        </div>
                        <div class="posgrado-mvv-card__body">
                            <p>Buscamos de manera permanente la obtención de nuevos productos y procesos y la mejora sustancial y significativa de lo ya existente, generando condiciones que hacen posible la apropiación, transferencia, transformación y producción del conocimiento. La innovación requiere que los colaboradores vayan más allá de las tareas asignadas para generar nuevas ideas, buscando la excelencia y el cumplimiento de los requisitos de calidad total de los productos y servicios que ofertamos. La creatividad exige una mente abierta, no condicionada, encaminada siempre a la transformación del mundo, mediante una vinculación permanente con el medio para la solución de los problemas del entorno.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>

        <!-- Bloque 4: Autoridades -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="title">Nuestras Autoridades</h2>
                <p class="description">Conoce al equipo líder que guía el camino de nuestra universidad.</p>
            </div>
        </div>

        @if(count($alta_direccion) > 0)
        <div class="row justify-content-center mb-5">
            @foreach($alta_direccion as $autoridad)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card text-center border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="rounded-circle overflow-hidden mx-auto mb-3 shadow-sm border border-2 border-white" style="width: 150px; height: 150px; background-color: #eee;">
                            <img src="{{ $autoridad['foto'] ? asset($autoridad['foto']) : asset('web/assets/images/svg-icons/instructor.svg') }}" alt="{{ $autoridad['nombre'] }}" class="img-fluid h-100 w-100" style="object-fit: cover;">
                        </div>
                        <h5 class="title mb-1 fs-5">{{ $autoridad['nombre'] }}</h5>
                        <p class="text-muted mb-3 small">{{ $autoridad['cargo'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
