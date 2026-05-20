<!-- Company Select -->
@php
    $isSuperUser = Auth::user()->isSuperUser();
    $isMultiple = isset($multiple) && $multiple == 'true';
    $companyId = old($fieldname, isset($item) ? $item->{$fieldname} : '');
    $isDisabled = ($snipeSettings->full_multiple_companies_support == '1' && !$isSuperUser) ? 'disabled="true"' : '';
    $selectClass = $isDisabled ? 'form-control' : 'form-control select2';
    $labelText = isset($translated_name) ? $translated_name : 'Société';
@endphp

<div class="form-group {{ $errors->has($fieldname) ? ' has-error' : '' }}">
    <label for="company_select" class="col-md-3 control-label">{{ $labelText }}</label>
    <div class="col-md-7 col-sm-12">
        <select
            class="{{ $selectClass }} js-data-ajax"
            data-endpoint="companies"
            data-placeholder="Sélectionner une société"
            name="{{ $fieldname }}"
            id="company_select"
            aria-label="{{ $fieldname }}"
            {{ $isDisabled }}
            {{ $isMultiple ? 'multiple="multiple"' : '' }}
            style="width: 100%">
            @if ($companyId && !$isMultiple)
                @php $company = \App\Models\Company::find($companyId); @endphp
                @if ($company)
                    <option value="{{ $companyId }}" selected="selected" role="option" aria-selected="true">
                        {{ $company->name }}
                    </option>
                @endif
            @elseif (isset($selected) && is_iterable($selected))
                @foreach ($selected as $id)
                    @php $company = \App\Models\Company::find($id); @endphp
                    @if ($company)
                        <option value="{{ $id }}" selected="selected" role="option" aria-selected="true">
                            {{ $company->name }}
                        </option>
                    @endif
                @endforeach
            @elseif (!$isMultiple)
                <option value="" role="option">Sélectionner une société</option>
            @endif
        </select>

        @if ($errors->has($fieldname))
            <div class="help-block">
                <i class="fas fa-times" aria-hidden="true"></i> {{ $errors->first($fieldname) }}
            </div>
        @endif
    </div>
</div>
