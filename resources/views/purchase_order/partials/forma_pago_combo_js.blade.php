<style>
    .combo-select { position: relative; }
    .combo-select .combo-select-toggle { height: 34px; }
    .combo-select-menu { width: 100%; max-height: 240px; overflow-y: auto; margin-top: 2px; }
    .combo-select-menu > li > a { padding: 6px 12px; }
    .combo-select-menu > li.active > a,
    .combo-select-menu > li.active > a:hover { background-color: #3c8dbc; color: #fff; }
</style>
<script type="text/javascript">
    // Combo (input + lista): permite elegir una opción o escribir un valor libre
    (function() {
        function cerrar($combo) {
            $combo.removeClass('open');
        }
        function abrir($combo) {
            $('.combo-select.open').not($combo).removeClass('open');
            $combo.addClass('open');
        }
        function filtrar($combo, mostrarTodo) {
            var texto = $.trim($combo.find('input').val());
            var $items = $combo.find('.combo-select-menu li');
            $items.each(function() {
                var valor = String($(this).find('a').data('value'));
                $(this).toggle(mostrarTodo || texto === '' || valor.indexOf(texto) === 0)
                    .toggleClass('active', valor === texto);
            });
            if (!$items.filter(':visible').length) cerrar($combo);
        }
        // Solo valida si el formulario ya tiene validador (purchase.js lo crea al guardar);
        // llamar .valid() antes lo inicializaría sin las reglas de purchase.js.
        function validarSiAplica($input) {
            var $form = $input.closest('form');
            if ($form.length && $form.data('validator')) $input.valid();
        }
        // Texto de ayuda: muestra cómo se interpretará el valor escrito
        function actualizarAyuda() {
            var v = $.trim($('#custom_field_3').val());
            var texto = '';
            if (/^\d+$/.test(v) && parseInt(v, 10) <= 100) {
                texto = parseInt(v, 10) === 0 ? 'Contado' : 'Credito con inicial al ' + parseInt(v, 10) + '%';
            }
            $('#custom_field_3_hint').text(texto);
        }

        $('.combo-select input').on('focus click', function(e) {
            e.stopPropagation();
            var $combo = $(this).closest('.combo-select');
            abrir($combo);
            filtrar($combo, true);
        }).on('input', function() {
            // Solo dígitos
            var limpio = this.value.replace(/\D/g, '');
            if (limpio !== this.value) this.value = limpio;
            var $combo = $(this).closest('.combo-select');
            abrir($combo);
            filtrar($combo, false);
            actualizarAyuda();
        }).on('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Tab') cerrar($(this).closest('.combo-select'));
        });

        $('.combo-select-toggle').on('click', function(e) {
            e.stopPropagation();
            var $combo = $(this).closest('.combo-select');
            if ($combo.hasClass('open')) {
                cerrar($combo);
            } else {
                $combo.find('input').trigger('focus');
            }
        });

        $('.combo-select-menu').on('click', 'a', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $combo = $(this).closest('.combo-select');
            var $input = $combo.find('input');
            $input.val($(this).data('value')).trigger('change');
            actualizarAyuda();
            validarSiAplica($input);
            cerrar($combo);
        });

        $(document).on('click', function() {
            $('.combo-select.open').removeClass('open');
        });

        actualizarAyuda();
    })();
</script>
