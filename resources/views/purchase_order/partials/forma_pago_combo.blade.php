{{--
    Forma de pago editable: se elige de la lista o se escribe un porcentaje
    entero de inicial (0 = Contado, 1-100 = Crédito con inicial al X%).
    Uso: @include('purchase_order.partials.forma_pago_combo', ['value' => ...])
--}}
@php
    $forma_pago_value = isset($value) && $value !== '' ? $value : null;
    $forma_pago_opciones = [10, 15, 20, 30, 40, 50, 60];
@endphp
<div class="input-group combo-select">
    <input type="text" inputmode="numeric" autocomplete="off" name="custom_field_3" id="custom_field_3"
        class="form-control" maxlength="3" placeholder="Seleccione o escriba % (0 = Contado)"
        value="{{ $forma_pago_value }}" required
        data-rule-digits="true" min="0" max="100"
        data-msg-digits="Ingrese un porcentaje entero (0 = Contado)."
        data-msg-min="Ingrese un porcentaje entre 0% y 100%."
        data-msg-max="Ingrese un porcentaje entre 0% y 100%.">
    <span class="input-group-btn">
        <button type="button" class="btn btn-default combo-select-toggle" tabindex="-1"><span class="caret"></span></button>
    </span>
    <ul class="dropdown-menu combo-select-menu">
        <li><a href="#" data-value="0">Contado <small class="text-muted">(0%)</small></a></li>
        @foreach($forma_pago_opciones as $opcion)
            <li><a href="#" data-value="{{ $opcion }}">Credito {{ $opcion }}%</a></li>
        @endforeach
    </ul>
</div>
<p class="help-block" id="custom_field_3_hint" style="margin-bottom: 0;"></p>
