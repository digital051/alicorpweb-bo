</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script defer src="<?php echo URL_PATH ?>/libs/jquery/dist/jquery.min.js"></script>
<script defer src="<?php echo URL_PATH ?>/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/editor-admin.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/sidebarmenu.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/app.min.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/noticias.js"></script>
<script defer src="<?php echo URL_PATH ?>/libs/simplebar/dist/simplebar.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/bootstrap.min.js"></script>
<script defer src="<?php echo URL_PATH ?>/js/docuinverstion.js"></script>



<!-- Alicorp Bolivia: confirmación unificada de eliminación (v2.0.2). -->
<style>
  .ec-delete-dialog[hidden] { display: none !important; }
  .ec-delete-dialog { position: fixed; inset: 0; z-index: 12000; display: flex; align-items: center; justify-content: center; padding: 20px; background: rgba(13, 25, 40, .58); backdrop-filter: blur(3px); }
  .ec-delete-dialog * { box-sizing: border-box; }
  .ec-delete-panel { width: min(100%, 440px); border-radius: 16px; padding: 28px; background: #fff; border: 1px solid #e9edf4; box-shadow: 0 22px 80px rgba(5, 17, 35, .24); font-family: inherit; }
  .ec-delete-icon { height: 52px; width: 52px; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: #fff0f0; color: #d43b3b; font-size: 25px; margin-bottom: 16px; }
  .ec-delete-heading { margin: 0 0 9px; color: #17283d; font-size: 20px; font-weight: 700; line-height: 1.3; }
  .ec-delete-description { color: #617089; font-size: 14px; line-height: 1.6; margin: 0 0 8px; }
  .ec-delete-subject { display: block; color: #344965; background: #f5f7fb; border: 1px solid #e8eef5; border-radius: 9px; font-size: 13px; line-height: 1.5; padding: 10px 12px; overflow-wrap: anywhere; margin: 12px 0 22px; }
  .ec-delete-actions { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
  .ec-delete-button { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 10px 17px; border-radius: 9px; font-weight: 600; font-size: 13px; cursor: pointer; border: 1px solid #dce4ef; transition: background .15s ease; }
  .ec-delete-cancel { background: #fff; color: #344965; }
  .ec-delete-cancel:hover { background: #f4f7fb; }
  .ec-delete-confirm { background: #dc3545; border-color: #dc3545; color: #fff; }
  .ec-delete-confirm:hover { background: #be2938; }
  .ec-delete-button:focus-visible { outline: 3px solid #8caafa; outline-offset: 2px; }
  body.ec-delete-open { overflow: hidden; }
  @media (max-width: 480px) { .ec-delete-panel { padding: 22px; } .ec-delete-actions { display: grid; grid-template-columns: 1fr 1fr; } }
</style>
<div id="ecDeleteDialog" class="ec-delete-dialog" role="presentation" hidden>
  <div class="ec-delete-panel" role="alertdialog" aria-modal="true" aria-labelledby="ecDeleteTitle" aria-describedby="ecDeleteDescription" tabindex="-1">
    <div class="ec-delete-icon" aria-hidden="true"><i class="ti ti-trash"></i></div>
    <h2 class="ec-delete-heading" id="ecDeleteTitle">¿Eliminar registro?</h2>
    <p class="ec-delete-description" id="ecDeleteDescription">Esta acción eliminará el registro seleccionado. Revisa antes de continuar.</p>
    <div class="ec-delete-subject" id="ecDeleteSubject" hidden></div>
    <div class="ec-delete-actions">
      <button type="button" class="ec-delete-button ec-delete-cancel" id="ecDeleteCancel">Cancelar</button>
      <button type="button" class="ec-delete-button ec-delete-confirm" id="ecDeleteConfirm">Sí, eliminar</button>
    </div>
  </div>
</div>
<script>
(function () {
  'use strict';
  var dialog = document.getElementById('ecDeleteDialog');
  if (!dialog) return;
  var panel = dialog.querySelector('.ec-delete-panel');
  var title = document.getElementById('ecDeleteTitle');
  var description = document.getElementById('ecDeleteDescription');
  var subject = document.getElementById('ecDeleteSubject');
  var cancel = document.getElementById('ecDeleteCancel');
  var confirmButton = document.getElementById('ecDeleteConfirm');
  var pendingHref = '';
  var lastFocus = null;
  var names = {
    'usuarios': ['usuario', 'usuario'],
    'noticias': ['noticia', 'noticia'],
    'promociones': ['promoción', 'promoción'],
    'banner': ['banner', 'banner'],
    'document-inversionista': ['documento', 'documento']
  };

  function getDeleteModule(href) {
    var url;
    try { url = new URL(href, window.location.href); } catch (e) { return null; }
    if (url.origin !== window.location.origin) return null;
    var match = url.pathname.match(/\/al-control\/(usuarios|noticias|promociones|banner|document-inversionista)-eliminar\/[^/]+\/?$/i);
    if (!match) return null;
    return { url: url.href, name: (names[match[1].toLowerCase()] || ['registro', 'registro'])[0] };
  }

  function closeDialog() {
    dialog.hidden = true;
    document.body.classList.remove('ec-delete-open');
    pendingHref = '';
    if (lastFocus && typeof lastFocus.focus === 'function' && lastFocus.isConnected) lastFocus.focus();
  }

  function openDialog(link, data) {
    pendingHref = data.url;
    confirmButton.disabled = false;
    confirmButton.textContent = 'Sí, eliminar';
    lastFocus = link;
    title.textContent = '¿Eliminar ' + data.name + '?';
    description.textContent = 'Esta acción eliminará el registro seleccionado y puede no ser reversible.';
    subject.textContent = '';
    subject.hidden = true;
    var row = link.closest('.ux-row, .ec-item, .di-item, .di-record, .user-record, tr, article');
    if (row) {
      var textNode = row.querySelector('.ux-name, .ec-title, .di-title, h3, h6, td:nth-child(2)');
      var label = textNode ? textNode.textContent.trim().replace(/\s+/g, ' ') : '';
      if (label && label.length <= 150 && !/^(editar|eliminar)$/i.test(label)) {
        subject.textContent = label;
        subject.hidden = false;
      }
    }
    dialog.hidden = false;
    document.body.classList.add('ec-delete-open');
    cancel.focus();
  }

  // Captura antes de los antiguos onclick="return confirm(...)" y los reemplaza.
  document.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('a[href]') : null;
    if (!link || dialog.contains(link)) return;
    var deletion = getDeleteModule(link.href);
    if (!deletion) return;
    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();
    openDialog(link, deletion);
  }, true);

  cancel.addEventListener('click', closeDialog);
  dialog.addEventListener('click', function (event) { if (event.target === dialog) closeDialog(); });
  confirmButton.addEventListener('click', function () {
    if (!pendingHref) return;
    var destination = pendingHref;
    pendingHref = '';
    confirmButton.disabled = true;
    confirmButton.textContent = 'Eliminando...';
    window.location.assign(destination);
  });
  document.addEventListener('keydown', function (event) {
    if (dialog.hidden) return;
    if (event.key === 'Escape') { event.preventDefault(); closeDialog(); return; }
    if (event.key === 'Tab') {
      var controls = [cancel, confirmButton].filter(function (el) { return !el.disabled; });
      if (!controls.length) return;
      if (event.shiftKey && document.activeElement === controls[0]) { event.preventDefault(); controls[controls.length - 1].focus(); }
      else if (!event.shiftKey && document.activeElement === controls[controls.length - 1]) { event.preventDefault(); controls[0].focus(); }
    }
  });
})();
</script>

</body>
</html>
