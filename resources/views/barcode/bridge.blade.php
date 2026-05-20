@extends('layouts.default')

@section('title') Passerelle Code-barres @stop

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="page-header">
        <h1>Lecture code-barres</h1>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Code scanné</strong></div>
        <div class="panel-body">
          <form id="scanForm" method="get" action="{{ route('barcode.bridge') }}" class="form-inline">
            <div class="input-group" style="width:100%">
              <input id="code" name="code" class="form-control" type="text" value="{{ $code ?? request()->query('code', '') }}" placeholder="Scannez ou saisissez le code...">
              <span class="input-group-btn" style="vertical-align: top">
                <button id="btnSearch" type="button" class="btn btn-primary">Rechercher</button>
                <button id="btnCamScan" type="button" class="btn btn-default" title="Scanner avec la caméra" style="margin-left:6px">Scanner</button>
              </span>
            </div>
          </form>
          <div id="camWrap" style="margin-top:10px; display:none;">
            <video id="camPreview" playsinline style="width:100%; max-height:320px; border:1px solid #ddd"></video>
            <div style="margin-top:6px">
              <select id="camSelect" class="form-control" style="max-width: 320px; display:inline-block;"></select>
              <button id="btnStopCam" type="button" class="btn btn-warning" style="margin-left:6px">Arrêter</button>
            </div>
            <p class="help-block" style="margin-top:6px;">
              La caméra nécessite un contexte sécurisé (HTTPS ou localhost) et une autorisation du navigateur.
            </p>
          </div>
          <p class="help-block">Le lecteur en mode clavier colle la valeur ici et envoie Entrée. La soumission est aussi déclenchée automatiquement.</p>

          @php $codeVal = ($code ?? request()->query('code', '')); @endphp
          @if($codeVal === '')
            <div class="alert alert-info" style="margin-top:10px;">Scannez un code-barres pour rechercher un actif.</div>
          @else
            @if(isset($asset) && $asset)
              <div class="alert alert-success" style="margin-top:10px;">
                <strong>Actif trouvé</strong><br>
                Code <code>{{ $codeVal }}</code> correspond à l'actif #{{ $asset->id }} — {{ $asset->name ?? ($asset->asset_tag ?? 'Actif') }}
              </div>
              @if($isCheckedOut)
                <a href="{{ route('hardware.checkin.create', $asset) }}" class="btn btn-success">Rentrée (check-in)</a>
              @else
                <a href="{{ route('hardware.checkout.create', $asset) }}" class="btn btn-primary">Sortie (check-out)</a>
              @endif
              <a href="{{ route('hardware.show', $asset) }}" class="btn btn-default" style="margin-left:8px;">Voir l'actif</a>
            @else
              <div class="alert alert-warning" style="margin-top:10px;">
                <strong>Aucun actif</strong><br>
                Aucun actif ne correspond au code <code>{{ $codeVal }}</code> (recherche par tag puis par numéro de série).
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Conseils</strong></div>
        <div class="panel-body">
          <ul>
            <li>Assurez-vous que le lecteur est en mode clavier (HID Keystroke) et envoie un "Entrée", "Tab" ou un retour chariot (CR/LF) après le scan.</li>
            <li>La recherche tente d'abord <code>asset_tag</code>, puis <code>serial</code>.</li>
            <li>Vous pouvez désactiver la redirection automatique via <code>?flow=0</code> dans l'URL.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/@zxing/library@0.20.0/umd/index.min.js"></script>
<script>
  (function(){
    var form = document.getElementById('scanForm');
    var input = document.getElementById('code');
    var submitting = false;
    var t;
    var globalBuffer = '';
    var globalTimer;

    function normalize(val){
      return String(val || '').replace(/[\r\n\t]/g, '').trim();
    }
    function submitNow(){
      if (submitting) return;
      submitting = true;
      // Nettoyer la valeur (supprime CR/LF/Tab)
      input.value = normalize(input.value);
      form.submit();
    }
    function debounceSubmit(){
      clearTimeout(t);
      // Soumettre après un court délai (les douchettes envoient souvent tout très vite)
      t = setTimeout(function(){
        var v = normalize(input.value);
        if (v.length >= 3) submitNow();
      }, 150);
    }

    if (input) {
      input.focus();
      input.select && input.select();

      // Enter, NumpadEnter, Tab
      input.addEventListener('keydown', function(e){
        if (e.key === 'Enter' || e.key === 'Tab') {
          e.preventDefault();
          submitNow();
        }
      });
      // keypress est parfois non déclenché => utiliser input
      input.addEventListener('input', function(){
        // Si CR/LF est présent en fin de buffer, on soumet immédiatement
        if (/\r|\n|\t/.test(input.value)) {
          submitNow();
        } else {
          debounceSubmit();
        }
      });
      // Au blur, tenter de soumettre si ça ressemble à un scan
      input.addEventListener('blur', function(){
        var v = normalize(input.value);
        if (v.length >= 3) submitNow();
      });
      // Bouton manuel
      var btn = document.getElementById('btnSearch');
      if (btn) btn.addEventListener('click', function(e){ e.preventDefault(); submitNow(); });
    }

    // Capture globale: si la douchette n'a pas mis le focus dans le champ
    function isTypingInField(e){
      var tag = (e.target && e.target.tagName || '').toLowerCase();
      return tag === 'input' || tag === 'textarea' || tag === 'select' || e.isComposing;
    }
    function resetGlobal(){
      globalBuffer = '';
      clearTimeout(globalTimer);
      globalTimer = null;
    }
    document.addEventListener('keydown', function(e){
      if (isTypingInField(e)) return; // ne capture pas si l'utilisateur tape dans un champ
      // Enter déclenche soumission si on a déjà un buffer
      if (e.key === 'Enter') {
        e.preventDefault();
        if (globalBuffer.length) {
          input.value = normalize(globalBuffer);
          resetGlobal();
          submitNow();
        }
        return;
      }
      // Ignorer touches de contrôle
      if (e.ctrlKey || e.altKey || e.metaKey) return;
      if (e.key && e.key.length === 1) {
        globalBuffer += e.key;
        clearTimeout(globalTimer);
        globalTimer = setTimeout(function(){
          if (globalBuffer.length >= 3) {
            input.value = normalize(globalBuffer);
            resetGlobal();
            submitNow();
          } else {
            resetGlobal();
          }
        }, 200); // délai court d'inactivité typique d'un scan
      }
    }, true);

    // --- Caméra (ZXing) ---
    var camBtn = document.getElementById('btnCamScan');
    var stopBtn = document.getElementById('btnStopCam');
    var camWrap = document.getElementById('camWrap');
    var camSelect = document.getElementById('camSelect');
    var camPreview = document.getElementById('camPreview');
    var codeReader = null;
    var currentDeviceId = null;

    function stopCamera(){
      try { if (codeReader) { codeReader.reset(); } } catch(e){}
      if (camPreview && camPreview.srcObject) {
        camPreview.srcObject.getTracks().forEach(function(t){ try { t.stop(); } catch(e){} });
        camPreview.srcObject = null;
      }
      if (camWrap) camWrap.style.display = 'none';
    }

    async function startCamera(){
      if (!window.ZXing || !window.ZXing.BrowserMultiFormatReader) {
        alert('Librairie de scan indisponible. Vérifiez votre connexion.');
        return;
      }
      camWrap.style.display = '';
      if (!codeReader) codeReader = new ZXing.BrowserMultiFormatReader();
      try {
        const devices = await ZXing.BrowserCodeReader.listVideoInputDevices();
        // Peupler le sélecteur
        camSelect.innerHTML = '';
        devices.forEach(function(d){
          var opt = document.createElement('option');
          opt.value = d.deviceId; opt.textContent = d.label || ('Caméra ' + (camSelect.length+1));
          camSelect.appendChild(opt);
        });
        if (devices.length === 0) {
          alert('Aucune caméra détectée.');
          return;
        }
        currentDeviceId = currentDeviceId || (devices[0] && devices[0].deviceId);
        camSelect.value = currentDeviceId;

        // Démarrer la lecture
        await codeReader.decodeFromVideoDevice(currentDeviceId, camPreview, function(result, err, controls){
          if (result) {
            // On a lu un code : remplir et soumettre
            input.value = normalize(result.getText());
            stopCamera();
            submitNow();
          }
        });
      } catch (e) {
        console.error(e);
        alert('Impossible d\'accéder à la caméra. Assurez-vous d\'être en HTTPS/localhost et d\'avoir autorisé l\'accès.');
      }
    }

    if (camBtn) camBtn.addEventListener('click', function(e){ e.preventDefault(); startCamera(); });
    if (stopBtn) stopBtn.addEventListener('click', function(e){ e.preventDefault(); stopCamera(); });
    if (camSelect) camSelect.addEventListener('change', function(){ currentDeviceId = camSelect.value; startCamera(); });
  })();
  </script>
@stop
