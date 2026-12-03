<div class="mv-popup" id="mv-popup">
    <div class="mv-popup__backdrop" data-mv-close></div>
    <section class="mv-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="mv-popup-title">
        <h2 id="mv-popup-title" class="mv-popup__title">Misión y Visión</h2>
        <button type="button" class="mv-popup__close" data-mv-close aria-label="Cerrar misión y visión">
            <iconify-icon icon="mdi:close" aria-hidden="true"></iconify-icon>
        </button>
        <img
            src="{{ asset('web/imagenes/mision-vision.png') }}"
            alt="Misión y Visión de la Universidad Privada de Trujillo. Misión: La Universidad Privada de Trujillo brinda una formación profesional integral y humanista de excelencia, generando conocimiento científico tecnológico que contribuye al desarrollo armónico y sostenible de la sociedad, abordando los problemas, retos y desafíos sociales, económicos, culturales, y ambientales que la aquejan con un alto espíritu de responsabilidad social y ética. Visión: Al 2027 nuestra universidad está integrada al mundo, reconocida por su aporte significativo al desarrollo humano, al responder a las demandas, retos y desafíos del entorno, favoreciendo con ello la competitividad y la sostenibilidad a través de la excelencia de sus egresados y la investigación e innovación actuando con un alto sentido de responsabilidad social y ética."
            width="1024"
            height="576"
            decoding="async">
    </section>
</div>

@push('scripts')
<script>
    (function () {
        var popup = document.getElementById('mv-popup');
        if (!popup) return;

        var bulletin = document.getElementById('home-bulletin');
        var holdBulletin = function () {
            if (!bulletin || popup.hidden || bulletin.hidden) return;
            bulletin.hidden = true;
            bulletin.dataset.mvDeferred = '1';
        };
        if (bulletin) {
            new MutationObserver(holdBulletin).observe(bulletin, { attributes: true, attributeFilter: ['hidden'] });
            holdBulletin();
        }

        var close = function () {
            popup.hidden = true;
            if (bulletin && bulletin.dataset.mvDeferred === '1') {
                delete bulletin.dataset.mvDeferred;
                bulletin.hidden = false;
            }
        };

        popup.querySelectorAll('[data-mv-close]').forEach(function (button) {
            button.addEventListener('click', close);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !popup.hidden) close();
        });

        var closeButton = popup.querySelector('.mv-popup__close');
        if (closeButton) closeButton.focus();
    })();
</script>
@endpush
