@props([
    'name' => 'locale',
    'selected' => 'fr-FR',
])
<select
    name="{{ $name }}"
    {{ $attributes->merge(['class' => 'select2', 'style' => 'width:100%']) }}
    aria-label="{{ $name }}"
    data-placeholder="Sélectionner une langue"
>
    <option value="fr-FR" selected="selected" role="option">Français (France)</option>
</select>
