<!-- Calculadora hipotecaria -->
@if(config('inmobiliaria.secciones.calculadora'))
<section class="calculator-section section-space" id="calculadora">
    <div class="container calculator-layout">
        <div class="calculator-intro reveal">
            <span class="eyebrow">PLANIFICA TU INVERSIÓN</span>
            <h2>Un primer paso hacia <em>tu próximo espacio.</em></h2>
            <p>Calcula una mensualidad estimada y explora distintos escenarios para tu compra.</p>
            <span class="calculator-disclaimer">Simulación orientativa. No constituye una oferta de crédito.</span>
        </div>

        <div class="calculator-card reveal">
            <div class="calculator-fields">
                <label class="form-field">
                    <span>Precio de la propiedad (MXN)</span>
                    <input type="number" id="calcPrecio" value="3500000" min="0" step="50000">
                </label>
                <label class="form-field">
                    <span>Enganche (%)</span>
                    <input type="number" id="calcEnganche" value="20" min="0" max="90">
                </label>
                <label class="form-field">
                    <span>Plazo (años)</span>
                    <select id="calcAnos">
                        <option value="10">10 años</option>
                        <option value="15">15 años</option>
                        <option value="20" selected>20 años</option>
                        <option value="25">25 años</option>
                    </select>
                </label>
                <label class="form-field">
                    <span>Tasa anual estimada (%)</span>
                    <input type="number" id="calcTasa" value="10.5" min="0" max="30" step="0.1">
                </label>
            </div>
            <div class="calculator-result">
                <span>Mensualidad estimada</span>
                <strong>$<span id="calcCuota">0</span></strong>
                <div class="result-breakdown">
                    <div><span>Enganche</span><b>$<span id="calcEngancheMonto">0</span></b></div>
                    <div><span>Monto de crédito</span><b>$<span id="calcMontoCredito">0</span></b></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
