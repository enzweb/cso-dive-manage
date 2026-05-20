@extends('layouts.default')

@section('title') Enrôlement NFC @stop

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="page-header">
        <h1>Enrôlement NFC</h1>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Tag détecté</strong></div>
        <div class="panel-body">
          <input id="uid" class="form-control" type="text" value="{{ $uid ?? request()->query('uid', '') }}" readonly>
          <p class="help-block">Transmis par l'application via l'URL ?uid=...</p>

          @if((($uid ?? request()->query('uid', '')) === ''))
            <div class="alert alert-warning" style="margin-top:10px;">Aucun UID reçu. Revenez via la page NFC.</div>
          @endif

          @if((($uid ?? request()->query('uid', '')) !== ''))
            @if(isset($asset) && $asset)
              <div class="alert alert-info" style="margin-top:10px;">
                <strong>Tag déjà associé</strong><br>
                UID <code>{{ $uid ?? request()->query('uid') }}</code> est lié à l'actif #{{ $asset->id }} — {{ $asset->name ?? ($asset->asset_tag ?? 'Actif') }}
              </div>
              @if($isCheckedOut)
                <a href="{{ route('hardware.checkin.create', $asset) }}" class="btn btn-success">Rentrée (check-in)</a>
              @else
                @if($canCheckout)
                  <a href="{{ route('hardware.checkout.create', $asset) }}" class="btn btn-primary">Sortie (check-out)</a>
                @else
                  <button class="btn btn-default" disabled>Indisponible pour sortie</button>
                @endif
              @endif

              <button id="btnUnlink" class="btn btn-warning" data-toggle="modal" data-target="#unlinkModal" style="margin-left:8px;">Dissocier le tag…</button>
            @else
              <div class="alert alert-warning" style="margin-top:10px;">
                <strong>Tag non associé</strong><br>
                UID <code>{{ $uid ?? request()->query('uid') }}</code> n'est lié à aucun actif. Associez-le ci-dessous.
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Associer / Réassigner</strong></div>
        <div class="panel-body">
          @if(!isset($asset) || !$asset)
            <div class="form-group">
              <label for="assetId">Choisir un actif sans tag</label>
              <select id="assetId" class="form-control">
                <option value="">— sélectionner —</option>
                @foreach(($unassignedAssets ?? []) as $a)
                  <option value="{{ $a->id }}">
                    #{{ $a->id }} • {{ $a->asset_tag }} — {{ $a->name ?? 'Sans nom' }} @if($a->model) ({{ $a->model->name }}) @endif
                  </option>
                @endforeach
              </select>
              <p class="help-block">Liste limitée aux 200 premiers résultats. Utilisez la recherche dans l'application si besoin.</p>
            </div>
          @else
            <div class="form-group">
              <label>Actif courant</label>
              <input type="text" readonly class="form-control" value="#{{ $asset->id }} • {{ $asset->asset_tag }} — {{ $asset->name }}">
              <p class="help-block">Le tag est déjà associé. Vous pouvez le dissocier, ou effectuer une sortie/entrée.</p>
            </div>
          @endif
          <div class="form-group">
            <label for="label">Label (optionnel)</label>
            <input id="label" type="text" class="form-control" placeholder="Étiquette du tag">
          </div>
          <button id="btnEnroll" class="btn btn-primary">Associer / Réassigner</button>
          <button id="btnLookup" class="btn btn-default">Vérifier</button>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Résultat</strong></div>
        <div class="panel-body">
          <pre id="out" style="min-height:120px;"></pre>
        </div>
      </div>
    </div>
  </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Modal dissociation -->
<div class="modal fade" id="unlinkModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Confirmer la dissociation</h4>
      </div>
      <div class="modal-body">
        <p>Vous êtes sur le point de dissocier le tag UID <code>{{ $uid ?? '' }}</code> de son actif. Cette action nécessite une confirmation supplémentaire.</p>
        <div class="checkbox">
          <label><input type="checkbox" id="confirmUnlinkStep"> Je comprends les implications de cette action.</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-warning" id="confirmUnlinkBtn" disabled>Dissocier définitivement</button>
      </div>
    </div>
  </div>
  </div>

<script>
  (function(){
    const $ = (id) => document.getElementById(id);
    const outEl = $("out");
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function print(result, ok=true){
      const ts = new Date().toLocaleString();
      outEl.textContent = `[${ts}]\n` + (ok ? '' : 'ERREUR: ') + (typeof result === 'string' ? result : JSON.stringify(result, null, 2));
      outEl.className = ok ? 'text-success' : 'text-danger';
    }

    // Aligner l'affichage du champ UID sur la valeur normalisée (évite les surprises si l'URL contient des ':')
    (function syncUidDisplay(){
      const el = $("uid");
      if (!el) return;
      const norm = normalizeUID(el.value);
      if (norm && el.value !== norm) el.value = norm;
    })();

    // Normalisation UID: retire tout sauf 0-9A-F, et force MAJUSCULE
    function normalizeUID(raw){
      return (raw || '').toString().trim().toUpperCase().replace(/[^0-9A-F]/g, '');
    }

    function getUID(){
      const v = $("uid") ? $("uid").value : '';
      return normalizeUID(v);
    }

    function toColonHex(u){
      const n = normalizeUID(u);
      return n.match(/.{1,2}/g)?.join(':') || n;
    }

    async function call(method, url, body) {
      const opt = { method, headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } };
      if (body) {
        opt.headers['Content-Type'] = 'application/json';
        opt.body = JSON.stringify(body);
      }
      const r = await fetch(url, opt);
      const txt = await r.text();
      let data = null;
      try { data = JSON.parse(txt); } catch(e) { data = txt; }
      if (!r.ok) throw { status: r.status, data };
      return data;
    }

    async function onLookup(){
      const uid = getUID();
      if (!uid) return print('UID manquant', false);
      try {
        try {
          const data = await call('GET', `/session-api/v1/nfc-tags/${encodeURIComponent(uid)}`);
          print({ used_uid: uid, data }, true);
        } catch (e1) {
          if (e1 && e1.status === 404) {
            const alt = toColonHex(uid);
            const data2 = await call('GET', `/session-api/v1/nfc-tags/${encodeURIComponent(alt)}`);
            print({ used_uid: alt, data: data2 }, true);
          } else {
            throw e1;
          }
        }
      } catch (e) { print(e.data || e, false); }
    }

    async function onEnroll(){
      const uid = getUID();
      const assetId = $("assetId") ? $("assetId").value : '';
      const label = $("label").value.trim();
      if (!uid || !assetId) return print('UID et Asset ID requis', false);
      try {
        // 1) Lookup pour savoir si le tag existe déjà
        let exists = false;
        try {
          await call('GET', `/session-api/v1/nfc-tags/${encodeURIComponent(uid)}`);
          exists = true;
        } catch (err) {
          if (err && err.status === 404) {
            const alt = toColonHex(uid);
            try { await call('GET', `/session-api/v1/nfc-tags/${encodeURIComponent(alt)}`); exists = true; } catch(e2){ if (!(e2 && e2.status === 404)) throw e2; }
          } else throw err;
        }

        // 2) Construire payload commun
        const payload = { uid, asset_id: Number(assetId) };
        if (label) payload.label = label;

        // 3) Créer ou réassigner
        let data;
        if (exists) {
          try {
            data = await call('PUT', `/session-api/v1/nfc-tags/${encodeURIComponent(uid)}`, payload);
          } catch (ePatch) {
            if (ePatch && ePatch.status === 422) {
              const alt = toColonHex(uid);
              const payloadAlt = { ...payload, uid: alt };
              data = await call('PUT', `/session-api/v1/nfc-tags/${encodeURIComponent(alt)}`, payloadAlt);
            } else { throw ePatch; }
          }
        } else {
          try {
            data = await call('POST', `/session-api/v1/nfc-tags`, payload);
          } catch (ePost) {
            if (ePost && ePost.status === 422) {
              const alt = toColonHex(uid);
              const payloadAlt = { ...payload, uid: alt };
              data = await call('POST', `/session-api/v1/nfc-tags`, payloadAlt);
            } else { throw ePost; }
          }
        }
        print({ used_uid: exists ? (data?.uid || payload.uid) : payload.uid, data }, true);
      } catch (e) {
        // Affiche clairement les erreurs de validation 422
        if (e && e.status === 422) {
          print({ message: 'Validation échouée (422)', details: e.data }, false);
        } else {
          print(e.data || e, false);
        }
      }
    }

    // Dissociation avec confirmation en 2 étapes via modal
    const confirmCheckbox = document.getElementById('confirmUnlinkStep');
    const confirmBtn = document.getElementById('confirmUnlinkBtn');
    if (confirmCheckbox && confirmBtn) {
      confirmCheckbox.addEventListener('change', function(){
        confirmBtn.disabled = !this.checked;
      });
      confirmBtn.addEventListener('click', async function(){
        const uid = getUID();
        if (!uid) return print('UID manquant', false);
        confirmBtn.disabled = true;
        try {
          await onUnlink();
        } catch (e) {
          print(e.data || e, false);
        } finally {
          confirmCheckbox.checked = false;
          confirmBtn.disabled = true;
        }
      });
    }

    async function onDelete(){
      const uid = getUID();
      if (!uid) return print('UID manquant', false);
      try {
        try {
          const data = await call('DELETE', `/session-api/v1/nfc-tags/${encodeURIComponent(uid)}`);
          print({ used_uid: uid, data }, true);
        } catch (e1) {
          if (e1 && e1.status === 404) {
            const alt = toColonHex(uid);
            const data2 = await call('DELETE', `/session-api/v1/nfc-tags/${encodeURIComponent(alt)}`);
            print({ used_uid: alt, data: data2 }, true);
          } else { throw e1; }
        }
      } catch (e) { print(e.data || e, false); }
    }

    // Dissocier le tag de l'actif courant
    async function onUnlink(){
      const uid = getUID();
      if (!uid) return print('UID manquant', false);
      try {
        try {
          const data = await call('PATCH', `/session-api/v1/nfc-tags/${encodeURIComponent(uid)}/unlink`);
          print({ used_uid: uid, data }, true);
        } catch (e1) {
          if (e1 && e1.status === 404) {
            const alt = toColonHex(uid);
            const data2 = await call('PATCH', `/session-api/v1/nfc-tags/${encodeURIComponent(alt)}/unlink`);
            print({ used_uid: alt, data: data2 }, true);
          } else { throw e1; }
        }
      } catch (e) { print(e.data || e, false); }
    }

    async function onCheckinByTag(){
      const uid = getUID();
      if (!uid) return print('UID manquant', false);
      try {
        try {
          const data = await call('POST', `/session-api/v1/hardware/checkinbytag`, { uid });
          print({ used_uid: uid, data }, true);
        } catch (e1) {
          if (e1 && e1.status === 422) {
            const alt = toColonHex(uid);
            const data2 = await call('POST', `/session-api/v1/hardware/checkinbytag`, { uid: alt });
            print({ used_uid: alt, data: data2 }, true);
          } else { throw e1; }
        }
      } catch (e) { print(e.data || e, false); }
    }

    // Bind events
    $("btnLookup") && $("btnLookup").addEventListener('click', onLookup);
    $("btnEnroll") && $("btnEnroll").addEventListener('click', onEnroll);
    // Les actions de checkin/checkout utilisent les routes Laravel (liens dans l'UI)
  })();
</script>
@stop
