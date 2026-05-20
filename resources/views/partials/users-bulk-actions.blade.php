@can('view', \App\Models\User::class)
    <div id="userBulkEditToolbar" class="pull-left" style="min-width:500px !important; padding-top: 10px;">

        @if (request('status')!='deleted')

            <form
                method="POST"
                action="{{ route('users/bulkedit') }}"
                accept-charset="UTF-8"
                class="form-inline"
                id="usersBulkForm"
            >
            @csrf

            <div id="users-toolbar" style="width:100% !important;">
                <label for="bulk_actions" class="sr-only">Actions groupées</label>
                <select name="bulk_actions" class="form-control select2" style="width: 50% !important;" aria-label="bulk_actions">

                    @can('update', \App\Models\User::class)
                        <option value="edit">Modifier</option>
                        <option value="send_assigned">Envoyer un email aux utilisateurs assignés</option>
                    @endcan

                    @can('delete', \App\Models\User::class)
                        <option value="delete">Supprimer</option>
                        <option value="merge">Fusionner les utilisateurs</option>
                    @endcan

                    <option value="bulkpasswordreset">Envoyer un lien de réinitialisation de mot de passe</option>
                    <option value="print">Imprimer les éléments assignés</option>
                </select>
                <button class="btn btn-primary" id="bulkUserEditButton" disabled>Exécuter</button>
            </div>
            </form>
        @endif

    </div>
@endcan
