{{-- Modale pour déclarer un défaut matériel --}}
<div class="modal fade" id="createDefectModal" tabindex="-1" role="dialog" aria-labelledby="createDefectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h2 class="modal-title" id="createDefectModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning"></i> 
                    Déclarer un défaut matériel
                </h2>
            </div>
            <form
                method="POST"
                action="{{ route('api.defects.store') }}"
                accept-charset="UTF-8"
                id="defectForm"
            >
                @csrf
                <input type="hidden" name="asset_id" value="{{$id}}"/>
                <input type="hidden" name="action_type" value="defect_declaration"/>

                <div class="modal-body">
                    <div class="alert alert-danger" id="modal_error_msg" style="display:none"></div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Information :</strong> Utilisez cette fenêtre pour signaler spécifiquement une défaillance ou un défaut matériel. Cela remontera automatiquement dans la synthèse des défauts.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="defect_severity" class="control-label">
                                    <strong>Gravité :</strong> <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="defect_severity" name="defect_severity" required>
                                    <option value="">-- Sélectionner la gravité --</option>
                                    <option value="mineur">Mineur</option>
                                    <option value="important">Important</option>
                                    <option value="critique">Critique</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="defect_category" class="control-label">
                                    <strong>Catégorie :</strong> <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="defect_category" name="defect_category" required>
                                    <option value="" selected disabled>-- Sélectionner une catégorie --</option>
                                    <option value="autre">Autre</option>
                                    <option value="respiratoire">Respiratoire</option>
                                    <option value="flottabilite">Flottabilité</option>
                                    <option value="vision">Vision</option>
                                    <option value="protection">Protection</option>
                                    <option value="propulsion">Propulsion</option>
                                    <option value="instrumentation">Instrumentation</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="defect_description" class="control-label">
                                    <strong>Description de la défaillance :</strong> <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="defect_description" name="defect_description" 
                                          rows="4" required
                                          placeholder="Décrivez précisément la défaillance ou le problème rencontré...">{{ old('defect_description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-warning" id="criticalWarning" style="display:none;">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Attention :</strong> Un défaut critique nécessite le retrait immédiat du matériel du service.
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning pull-right" id="modal-save-defect">
                        <i class="fas fa-exclamation-triangle"></i> Signaler le défaut
                    </button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

@push('js')
<script>
$(document).ready(function() {
    // Gestion de l'affichage de l'alerte critique
    $('#defect_severity').change(function() {
        if ($(this).val() === 'critique') {
            $('#criticalWarning').slideDown();
        } else {
            $('#criticalWarning').slideUp();
        }
    });

    // Gestion de la soumission du formulaire
    $('#defectForm').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $('#modal-save-defect');

        // Cacher les messages d'erreur précédents
        $('#modal_error_msg').hide().empty();

        // Désactiver le bouton pour éviter le double-submit
        $btn.prop('disabled', true).addClass('disabled');

        // Récupérer les données du formulaire
        var formData = $form.serialize();

        // Envoyer la requête AJAX
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response && response.success) {
                    // 1) Émettre un événement DOM pour que les pages hôtes puissent réagir (ex: forcer statut Indisponible)
                    try {
                        var evt = new CustomEvent('defect:created', { detail: response });
                        window.dispatchEvent(evt);
                    } catch (e) {}

                    // 2) Si une callback globale est fournie, l'appeler
                    if (typeof window.defectCreatedCallback === 'function') {
                        try { window.defectCreatedCallback(response); } catch (e) {}
                        return; // ne pas recharger si la page gère l'UX
                    }

                    // 3) Par défaut, comportement historique: recharger
                    window.location.reload();
                } else {
                    // Réponse inattendue mais pas d'erreur HTTP
                    $('#modal_error_msg')
                        .html('<strong>Erreur :</strong> Réponse inattendue du serveur. Veuillez réessayer.')
                        .slideDown();
                }
            },
            error: function(xhr) {
                var message = 'Une erreur est survenue. Veuillez réessayer.';
                var details = '';

                // Tenter d'extraire des erreurs JSON si disponibles
                try {
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            var errorHtml = '<ul>';
                            $.each(errors, function(key, value) {
                                if ($.isArray(value)) {
                                    errorHtml += '<li>' + value[0] + '</li>';
                                } else {
                                    errorHtml += '<li>' + value + '</li>';
                                }
                            });
                            errorHtml += '</ul>';
                            details = errorHtml;
                        } else if (xhr.responseJSON.message) {
                            details = '<div>' + xhr.responseJSON.message + '</div>';
                        }
                    }
                } catch (e) {}

                // Cas particuliers 401/403/500 sans payload JSON structuré
                if (!details) {
                    if (xhr.status === 401) {
                        details = '<div>Vous n\'êtes pas authentifié. Merci de vous reconnecter.</div>';
                    } else if (xhr.status === 403) {
                        details = '<div>Vous n\'avez pas les autorisations nécessaires pour déclarer un défaut sur cet équipement.</div>';
                    } else if (xhr.status === 404) {
                        details = '<div>Ressource introuvable. Merci de réessayer depuis la fiche équipement.</div>';
                    } else if (xhr.status >= 500) {
                        details = '<div>Erreur serveur (' + xhr.status + '). Veuillez réessayer plus tard.</div>';
                    } else if (xhr.responseText) {
                        // Dernier recours: afficher un extrait de la réponse texte
                        details = '<pre style="white-space:pre-wrap;max-height:200px;overflow:auto">' + $('<div/>').text(xhr.responseText).html() + '</pre>';
                    }
                }

                $('#modal_error_msg')
                    .html('<strong>Erreur :</strong> ' + message + (details ? '<br/>' + details : ''))
                    .slideDown();
            },
            complete: function() {
                // Réactiver le bouton
                $btn.prop('disabled', false).removeClass('disabled');
            }
        });
    });

    // Suppression d'un défaut: ouvrir une modale cohérente au lieu d'un confirm natif
    $(document).on('click', '.delete-defect', function(e) {
        e.preventDefault();
        var defectId = $(this).data('id');
        if (!defectId) { return; }
        $('#deleteDefectId').val(defectId);
        try {
            // S'assurer que la modale est au niveau du <body> pour éviter les problèmes d'overflow/z-index
            var $modal = $('#deleteDefectModal');
            if ($modal.length && $modal.parent()[0] !== document.body) {
                $modal.appendTo('body');
            }
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modalEl = document.getElementById('deleteDefectModal');
                var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            } else {
                $('#deleteDefectModal').modal('show');
            }
        } catch (e2) {
            $('#deleteDefectModal').modal('show');
        }
    });

    // Confirmer la suppression du défaut via l'API
    $('#confirmDeleteDefect').on('click', function() {
        var defectId = $('#deleteDefectId').val();
        if (!defectId) { return; }
        var baseUrl = $('meta[name="baseUrl"]').attr('content') || '/';
        var url = baseUrl.replace(/\/$/, '') + '/api/v1/defects/' + defectId;

        // Désactiver les boutons pendant l'appel
        var $btn = $(this);
        $btn.prop('disabled', true).text('Suppression...');

        $.ajax({
            url: url,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(resp) {
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        var modalEl = document.getElementById('deleteDefectModal');
                        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modal.hide();
                    } else {
                        $('#deleteDefectModal').modal('hide');
                    }
                } catch (e) {}
                // Recharger pour rafraîchir l'onglet et les compteurs
                window.location.reload();
            },
            error: function(xhr) {
                // Afficher une alerte non bloquante
                var msg = 'La suppression a échoué. Veuillez réessayer.';
                if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#deleteDefectError').text(msg).show();
            },
            complete: function() {
                $btn.prop('disabled', false).text('Supprimer définitivement');
            }
        });
    });
});
</script>
@endpush

{{-- Modale de confirmation de suppression d'un défaut (même style que déclaration) --}}
<div class="modal fade" id="deleteDefectModal" tabindex="-1" role="dialog" aria-labelledby="deleteDefectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h2 class="modal-title" id="deleteDefectModalLabel">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    Supprimer le défaut
                </h2>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" id="deleteDefectError" style="display:none"></div>
                <div class="alert alert-warning">
                    <i class="fas fa-triangle-exclamation"></i>
                    <strong>Attention :</strong> Cette action est irréversible. La suppression du défaut sera historisée et ne pourra pas être annulée.
                </div>
                <p>
                    Confirmez-vous la suppression définitive de ce défaut ?
                </p>
                <input type="hidden" id="deleteDefectId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger pull-right" id="confirmDeleteDefect">
                    <i class="fas fa-trash"></i> Supprimer définitivement
                </button>
            </div>
        </div>
    </div>
</div>
