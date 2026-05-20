<!-- modals/partials/name.blade.php -->
@php
    $required = $required ?? '';
@endphp
<div class="dynamic-form-row" style="margin-bottom: 15px;">
    <div class="col-md-4 col-xs-12">
        <label for="modal-name" style="margin-top: 7px;">Nom</label>
    </div>
    <div class="col-md-8 col-xs-12">
        <input type='text' 
               name="name" 
               id='modal-name' 
               class="form-control" 
               style="width: 100%; height: 34px;" 
               {{$required ? 'required' : ''}}>
    </div>
</div>
<!-- modals/partials/name.blade.php -->