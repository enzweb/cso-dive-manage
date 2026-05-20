<div>
    <!-- EULA text -->
    <div class="form-group {{ $errors->has('eula_text') ? 'error' : '' }}">
        <label for="eula_text" class="col-md-3 control-label">Texte du CLUF (EULA)</label>
        <div class="col-md-7">
            <x-input.textarea
                name="eula_text"
                wire:model.live="eulaText"
                aria-label="eula_text"
                :disabled="$this->eulaTextDisabled"
            />
            <p class="help-block">Ce champ permet d'ajouter des conditions d'utilisation spécifiques à cette catégorie. Si laissé vide, le CLUF par défaut sera utilisé.</p>
            <p class="help-block">La mise en forme Markdown est prise en charge. <a href="https://help.github.com/articles/basic-writing-and-formatting-syntax/" target="_new">En savoir plus sur la syntaxe Markdown</a>.</p>
            {!! $errors->first('eula_text', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
        </div>
        @if ($this->eulaTextDisabled)
            <input type="hidden" name="eula_text" wire:model.live="eulaText" />
        @endif
    </div>

    <!-- Use default checkbox -->
    <div class="form-group">
        <div class="col-md-9 col-md-offset-3">
            @if ($defaultEulaText!='')
                <label class="form-control">
                    <input
                        type="checkbox"
                        name="use_default_eula"
                        value="1"
                        wire:model.live="useDefaultEula"
                        aria-label="use_default_eula"
                    />
                    <span>Utiliser le CLUF par défaut</span>
                </label>
            @else
                <label class="form-control form-control--disabled">
                    <input
                        type="checkbox"
                        name="use_default_eula"
                        value="0"
                        wire:model.live="useDefaultEula"
                        aria-label="use_default_eula"
                        disabled
                    />
                    <span>Aucun CLUF par défaut n'a été défini. Définissez d'abord un CLUF par défaut dans les paramètres généraux.</span>
                </label>
            @endif
        </div>
    </div>

    <!-- Require Acceptance -->
    <div class="form-group">
        <div class="col-md-9 col-md-offset-3">
            <label class="form-control">
                <input
                    type="checkbox"
                    name="require_acceptance"
                    value="1"
                    wire:model.live="requireAcceptance"
                    aria-label="require_acceptance"
                />
                Exiger l'acceptation des utilisateurs pour les équipements de cette catégorie
            </label>
        </div>
    </div>

    @if ($requireAcceptance)
        <div class="form-group">
            <div class="col-md-9 col-md-offset-3">
                <label class="form-control">
                    <input
                        type="checkbox"
                        name="alert_on_response"
                        value="1"
                        wire:model="alertOnResponse"
                    />
                    Envoyer un email à l'utilisateur lors de l'acceptation
                </label>
            </div>
        </div>
    @endif

    <!-- Email on Checkin -->
    <div class="form-group">
        <div class="col-md-9 col-md-offset-3">
            <label class="form-control">
                <input
                    type="checkbox"
                    name="checkin_email"
                    value="1"
                    wire:model.live="sendCheckInEmail"
                    aria-label="checkin_email"
                    @disabled($this->sendCheckInEmailDisabled)
                />
                Envoyer un email à l'utilisateur lors du retour de l'actif
            </label>
            @if ($this->shouldDisplayEmailMessage)
                <div class="callout callout-info">
                    <i class="far fa-envelope"></i>
                    <span>{{ $this->emailMessage }}</span>
                </div>
            @endif
            @if ($this->sendCheckInEmailDisabled)
                <input type="hidden" name="checkin_email" wire:model.live="sendCheckInEmail" />
            @endif
        </div>
    </div>
</div>
