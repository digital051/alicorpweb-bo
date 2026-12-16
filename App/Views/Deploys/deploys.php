<?php // Alicorp Bolivia - Deploys UI v2.0.4. Solo presentación: preserva endpoints y payloads. ?>
<style>
.ec-deploy{min-width:0;max-width:100%;color:#243854}
.ec-deploy *,.ec-deploy *::before,.ec-deploy *::after{box-sizing:border-box}
.ec-deploy .ec-panel{background:#fff;border:1px solid #e6ebf3;border-radius:14px;box-shadow:0 4px 22px rgba(29,47,74,.035)}
.ec-deploy .ec-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:24px}
.ec-deploy .ec-title{margin:0;font-weight:700;font-size:20px;color:#18283e}
.ec-deploy .ec-subtitle{color:#728099;font-size:13px;margin:5px 0 0}
.ec-deploy .ec-pipeline{padding:0 24px 24px;display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.ec-deploy .ec-stage{font-size:12px;font-weight:700;padding:8px 14px;border:1px solid #dce7fc;border-radius:9px;background:#f5f8ff;color:#365aaf}
.ec-deploy .ec-arrow{color:#9baac0;font-weight:700}
.ec-deploy .ec-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.ec-deploy .ec-env{border:1px solid #e6ebf3;border-radius:14px;background:#fff;overflow:hidden;box-shadow:0 4px 18px rgba(29,47,74,.045);display:flex;flex-direction:column;min-width:0}
.ec-deploy .ec-env-head{display:flex;gap:12px;align-items:flex-start;padding:22px 22px 17px;border-bottom:1px solid #edf0f5}
.ec-deploy .ec-env-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex:0 0 44px}
.ec-deploy .ec-staging .ec-env-icon{color:#315fce;background:#ebf2ff}
.ec-deploy .ec-production .ec-env-icon{color:#b72e3b;background:#fff0f1}
.ec-deploy .ec-env-heading{margin:0;font-size:17px;font-weight:700;color:#18283e}
.ec-deploy .ec-desc{margin:3px 0 0;font-size:12px;color:#68778f;line-height:1.6}
.ec-deploy .ec-badge{margin-left:auto;font-size:11px;font-weight:700;white-space:nowrap;padding:5px 9px;border-radius:999px}
.ec-deploy .ec-staging .ec-badge{background:#e9f1ff;color:#315fce}
.ec-deploy .ec-production .ec-badge{background:#fff0f1;color:#b72e3b}
.ec-deploy .ec-env-body{padding:20px 22px;flex:1}
.ec-deploy .ec-route{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:16px}
.ec-deploy .ec-route code{color:#4263a4;border:1px solid #e1e9f6;background:#f7faff;border-radius:7px;padding:6px 9px;font-size:12px}
.ec-deploy .ec-steps{list-style:none;margin:0;padding:0;display:grid;gap:13px}
.ec-deploy .ec-steps li{display:flex;gap:10px;align-items:flex-start;font-size:13px;line-height:1.55;color:#51637d}
.ec-deploy .ec-step-no{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;flex:0 0 22px;font-size:11px;font-weight:700;color:#4263a4;background:#eef3fe}
.ec-deploy .ec-env-footer{padding:17px 22px 22px;border-top:1px solid #edf0f5}
.ec-deploy .ec-action{width:100%;display:inline-flex;justify-content:center;align-items:center;gap:9px;border:0;border-radius:9px;min-height:44px;padding:10px 16px;font-weight:700;font-size:13px;color:#fff;cursor:pointer;transition:background .15s,transform .15s}
.ec-deploy .ec-action:hover{transform:translateY(-1px)}
.ec-deploy .ec-action:disabled{opacity:.65;cursor:wait;transform:none}
.ec-deploy .ec-staging .ec-action{background:#4f78ec}
.ec-deploy .ec-staging .ec-action:hover{background:#3b64d4}
.ec-deploy .ec-production .ec-action{background:#dc4650}
.ec-deploy .ec-production .ec-action:hover{background:#c43842}
.ec-deploy .ec-hint{font-size:12px;color:#7a889b;margin:10px 0 0;text-align:center}
.ec-deploy .ec-feedback{padding:18px 20px;margin-top:18px;display:none;align-items:flex-start;gap:12px;border-radius:12px;font-size:13px;line-height:1.55}
.ec-deploy .ec-feedback[data-state="loading"]{display:flex;background:#f3f7ff;color:#345ba8;border:1px solid #dce8ff}
.ec-deploy .ec-feedback[data-state="success"]{display:flex;background:#effaf4;color:#14643e;border:1px solid #ccebd9}
.ec-deploy .ec-feedback[data-state="error"]{display:flex;background:#fff2f3;color:#a62b39;border:1px solid #f5cbd0}
.ec-deploy .ec-feedback strong{display:block;margin-bottom:3px}
.ec-deploy .ec-safety{margin-top:16px;color:#64748b;font-size:12px;line-height:1.6;padding:0 5px}
.ec-deploy .ec-overlay[hidden],.ec-deploy #ecConfirmTypeBlock[hidden]{display:none!important}
.ec-deploy .ec-overlay{position:fixed;inset:0;z-index:1500;background:rgba(10,18,32,.55);display:flex;align-items:center;justify-content:center;padding:18px}
.ec-deploy .ec-dialog{width:min(480px,100%);max-height:calc(100vh - 36px);overflow:auto;background:#fff;border-radius:16px;box-shadow:0 20px 65px rgba(12,25,43,.22);padding:26px;color:#243854}
.ec-deploy .ec-dialog-icon{display:flex;width:52px;height:52px;align-items:center;justify-content:center;border-radius:14px;background:#fff0f1;color:#b72e3b;margin-bottom:16px;font-size:25px}
.ec-deploy .ec-dialog h3{margin:0 0 9px;font-size:19px;font-weight:700;color:#17283f}
.ec-deploy .ec-dialog p{font-size:13px;color:#68778f;line-height:1.65;margin:0 0 14px}
.ec-deploy .ec-dialog label{display:block;font-size:12px;font-weight:700;color:#243854;margin:0 0 7px}
.ec-deploy .ec-dialog input{height:43px;width:100%;border:1px solid #dce4f0;border-radius:9px;padding:10px 12px;color:#243854;font-size:14px}
.ec-deploy .ec-dialog input:focus{outline:2px solid #c6d8ff;outline-offset:1px}
.ec-deploy .ec-dialog-buttons{margin-top:18px;display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap}
.ec-deploy .ec-dialog-btn{border-radius:9px;border:1px solid #e1e7f1;background:#fff;padding:10px 16px;min-height:42px;color:#445776;font-size:13px;font-weight:700;cursor:pointer}
.ec-deploy .ec-dialog-btn--danger{background:#dc4650;border-color:#dc4650;color:#fff}
.ec-deploy .ec-dialog-btn--primary{background:#4f78ec;border-color:#4f78ec;color:#fff}
.ec-deploy .ec-dialog-btn--danger:disabled{opacity:.5;cursor:not-allowed}
.ec-deploy .ec-error-note{min-height:16px;color:#b72e3b;font-size:12px;margin-top:7px}
@media(max-width:820px){.ec-deploy .ec-grid{grid-template-columns:1fr}.ec-deploy .ec-head{padding:19px 16px}.ec-deploy .ec-pipeline{padding:0 16px 19px}.ec-deploy .ec-env-head,.ec-deploy .ec-env-body{padding:18px 16px}.ec-deploy .ec-env-footer{padding:16px}.ec-deploy .ec-title{font-size:18px}}
</style>
<div class="container-fluid ec-deploy" id="ecDeployUi">
    <section class="ec-panel mb-4" aria-labelledby="ec-deploy-title">
        <div class="ec-head">
            <div>
                <h2 class="ec-title" id="ec-deploy-title">Despliegues</h2>
                <p class="ec-subtitle">Control de versiones y publicación de Alicorp Bolivia. Selecciona el ambiente de destino.</p>
            </div>
            <span class="ec-stage">Flujo Git automatizado</span>
        </div>
        <div class="ec-pipeline" aria-label="Flujo de despliegue">
            <span class="ec-stage">Desarrollo · dev</span><span class="ec-arrow">→</span>
            <span class="ec-stage">Staging · staging</span><span class="ec-arrow">→</span>
            <span class="ec-stage">Producción · pro</span>
        </div>
    </section>

    <div class="ec-grid">
        <article class="ec-env ec-staging" aria-labelledby="ec-staging-title">
            <div class="ec-env-head">
                <div class="ec-env-icon"><i class="ti ti-rocket" style="font-size:22px" aria-hidden="true"></i></div>
                <div>
                    <h3 id="ec-staging-title" class="ec-env-heading">Staging</h3>
                    <p class="ec-desc">Ambiente de pruebas y validación antes de publicar.</p>
                </div>
                <span class="ec-badge">Pruebas</span>
            </div>
            <div class="ec-env-body">
                <div class="ec-route"><code>dev</code><span class="ec-arrow">→</span><code>staging</code></div>
                <ol class="ec-steps">
                    <li><span class="ec-step-no">1</span><span>Solicita el workflow para integrar <strong>dev</strong> en <strong>staging</strong>.</span></li>
                    <li><span class="ec-step-no">2</span><span>El pipeline realiza el despliegue al servidor de Staging.</span></li>
                    <li><span class="ec-step-no">3</span><span>Se ejecutan migraciones <code>phinx migrate -e staging</code> según el workflow configurado.</span></li>
                </ol>
            </div>
            <div class="ec-env-footer">
                <button type="button" id="btn-staging" class="ec-action" data-endpoint="/al-control/deploys/ajax-staging"><i class="ti ti-rocket" aria-hidden="true"></i> Solicitar deploy a Staging</button>
                <p class="ec-hint">La solicitud no confirma que el despliegue haya finalizado.</p>
            </div>
        </article>

        <article class="ec-env ec-production" aria-labelledby="ec-prod-title">
            <div class="ec-env-head">
                <div class="ec-env-icon"><i class="ti ti-alert-triangle" style="font-size:22px" aria-hidden="true"></i></div>
                <div>
                    <h3 id="ec-prod-title" class="ec-env-heading">Producción</h3>
                    <p class="ec-desc">Publicación del sitio. Requiere confirmación explícita.</p>
                </div>
                <span class="ec-badge">Crítico</span>
            </div>
            <div class="ec-env-body">
                <div class="ec-route"><code>staging</code><span class="ec-arrow">→</span><code>pro</code></div>
                <ol class="ec-steps">
                    <li><span class="ec-step-no">1</span><span>Solicita el workflow para integrar <strong>staging</strong> en <strong>pro</strong>.</span></li>
                    <li><span class="ec-step-no">2</span><span>El pipeline realiza el despliegue al servidor de Producción.</span></li>
                    <li><span class="ec-step-no">3</span><span>Se ejecutan migraciones <code>phinx migrate -e pro</code> según el workflow configurado.</span></li>
                </ol>
            </div>
            <div class="ec-env-footer">
                <button type="button" id="btn-prod" class="ec-action" data-endpoint="/al-control/deploys/ajax-production"><i class="ti ti-ship" aria-hidden="true"></i> Solicitar deploy a Producción</button>
                <p class="ec-hint">Debes escribir <strong>PROD</strong> antes de confirmar.</p>
            </div>
        </article>
    </div>

    <div class="ec-feedback" id="ecDeployFeedback" aria-live="polite" role="status" data-state="idle">
        <i class="ti ti-info-circle" style="font-size:19px" aria-hidden="true"></i>
        <div><strong id="ecDeployFeedbackTitle"></strong><span id="ecDeployFeedbackText"></span></div>
    </div>
    <p class="ec-safety">Revisa el resultado final y los logs del workflow en GitHub Actions. Esta pantalla informa si GitHub aceptó la solicitud, no el resultado final del despliegue.</p>

    <div class="ec-overlay" id="ecDeployConfirm" role="presentation" hidden>
        <div class="ec-dialog" role="dialog" aria-modal="true" aria-labelledby="ecConfirmTitle" aria-describedby="ecConfirmDesc">
            <div class="ec-dialog-icon" id="ecConfirmIcon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></div>
            <h3 id="ecConfirmTitle">Confirmar despliegue a Producción</h3>
            <p id="ecConfirmDesc">Vas a solicitar la integración de <strong>staging → pro</strong> y ejecutar el flujo de publicación. Comprueba que las pruebas de Staging estén aprobadas.</p>
            <div id="ecConfirmTypeBlock">
                <label for="ecConfirmInput">Escribe <strong>PROD</strong> para continuar</label>
                <input id="ecConfirmInput" type="text" placeholder="PROD" autocomplete="off" spellcheck="false" maxlength="20">
            </div>
            <div class="ec-error-note" id="ecConfirmError" aria-live="polite"></div>
            <div class="ec-dialog-buttons">
                <button type="button" class="ec-dialog-btn" id="ecConfirmCancel">Cancelar</button>
                <button type="button" class="ec-dialog-btn ec-dialog-btn--danger" id="ecConfirmAccept" disabled>Confirmar solicitud</button>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    'use strict';
    const root = document.getElementById('ecDeployUi');
    if (!root) return;
    const staging = root.querySelector('#btn-staging');
    const prod = root.querySelector('#btn-prod');
    const overlay = root.querySelector('#ecDeployConfirm');
    const input = root.querySelector('#ecConfirmInput');
    const typeBlock = root.querySelector('#ecConfirmTypeBlock');
    const dialogTitle = root.querySelector('#ecConfirmTitle');
    const dialogDesc = root.querySelector('#ecConfirmDesc');
    const dialogIcon = root.querySelector('#ecConfirmIcon');
    const accept = root.querySelector('#ecConfirmAccept');
    const cancel = root.querySelector('#ecConfirmCancel');
    const error = root.querySelector('#ecConfirmError');
    const feedback = root.querySelector('#ecDeployFeedback');
    const feedbackTitle = root.querySelector('#ecDeployFeedbackTitle');
    const feedbackText = root.querySelector('#ecDeployFeedbackText');
    let inFlight = false;
    let previousFocus = null;
    let pendingButton = null;

    function showFeedback(state, title, message) {
        feedback.dataset.state = state;
        feedbackTitle.textContent = title;
        feedbackText.textContent = message;
    }
    function setBusy(value) {
        inFlight = value;
        staging.disabled = value;
        prod.disabled = value;
        staging.setAttribute('aria-busy', value ? 'true' : 'false');
        prod.setAttribute('aria-busy', value ? 'true' : 'false');
    }
    async function requestDeploy(button) {
        if (inFlight) return;
        const environment = button === prod ? 'Producción' : 'Staging';
        setBusy(true);
        showFeedback('loading', 'Enviando solicitud a ' + environment, 'Comunicando la solicitud con el servidor…');
        try {
            const response = await fetch(button.dataset.endpoint, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                credentials: 'same-origin',
                body: JSON.stringify({
                    source: 'dashboard',
                    reason: button === prod
                        ? 'Deploy solicitado desde Alicorp Control: staging -> pro'
                        : 'Deploy solicitado desde Alicorp Control: dev -> staging',
                    ts: Date.now()
                })
            });
            const raw = await response.text();
            let data;
            try { data = JSON.parse(raw); } catch (_) { throw new Error('El servidor devolvió una respuesta no válida. Revisa la respuesta y los logs del endpoint de despliegue.'); }
            if (!response.ok || data.ok !== true) throw new Error(data.message || 'El servidor no aceptó la solicitud.');
            showFeedback('success', 'Solicitud enviada a ' + environment, (data.message || 'GitHub aceptó la solicitud.') + ' Revisa GitHub Actions para conocer el resultado final.');
        } catch (err) {
            showFeedback('error', 'No se pudo solicitar el despliegue', err && err.message ? err.message : 'Error inesperado.');
        } finally {
            setBusy(false);
        }
    }
    function closeModal() {
        overlay.hidden = true;
        input.value = '';
        error.textContent = '';
        accept.disabled = true;
        pendingButton = null;
        if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
    }
    function openModal(button) {
        if (inFlight) return;
        pendingButton = button;
        previousFocus = document.activeElement;
        const isProd = button === prod;
        dialogTitle.textContent = isProd ? 'Confirmar despliegue a Producción' : 'Confirmar despliegue a Staging';
        dialogDesc.textContent = isProd
            ? 'Vas a solicitar el workflow de staging → pro y el despliegue en Producción. Comprueba que las pruebas de Staging estén aprobadas.'
            : 'Vas a solicitar el workflow de dev → staging. Confirma que los cambios están listos para las pruebas en Staging.';
        dialogIcon.style.background = isProd ? '#fff0f1' : '#ebf2ff';
        dialogIcon.style.color = isProd ? '#b72e3b' : '#315fce';
        dialogIcon.innerHTML = isProd ? '<i class="ti ti-alert-triangle" aria-hidden="true"></i>' : '<i class="ti ti-rocket" aria-hidden="true"></i>';
        typeBlock.hidden = !isProd;
        accept.classList.toggle('ec-dialog-btn--danger', isProd);
        accept.classList.toggle('ec-dialog-btn--primary', !isProd);
        accept.textContent = isProd ? 'Confirmar Producción' : 'Confirmar Staging';
        accept.disabled = isProd;
        input.value = '';
        error.textContent = '';
        overlay.hidden = false;
        if (isProd) input.focus(); else cancel.focus();
    }
    staging.addEventListener('click', function () { openModal(staging); });
    prod.addEventListener('click', function () { openModal(prod); });
    input.addEventListener('input', function () {
        accept.disabled = input.value.trim() !== 'PROD';
        error.textContent = '';
    });
    cancel.addEventListener('click', closeModal);
    accept.addEventListener('click', function () {
        const target = pendingButton;
        if (!target) return;
        if (target === prod && input.value.trim() !== 'PROD') {
            error.textContent = 'Debes escribir PROD exactamente.';
            input.focus();
            return;
        }
        closeModal();
        requestDeploy(target);
    });
    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) closeModal();
    });
    document.addEventListener('keydown', function (event) {
        if (overlay.hidden) return;
        if (event.key === 'Escape') { event.preventDefault(); closeModal(); }
        if (event.key === 'Tab') {
            const focusables = [input, cancel, accept].filter(el => !el.disabled && !el.closest('[hidden]'));
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
})();
</script>
