<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        body {
            font-family:'Dejavu Sans', Arial, Helvetica, sans-serif;
            font-size: 11px;
        }
    </style>
</head>
<body>

@if ($logo)
    <center>
        <img src="{{ $logo }}">
        <p>{{$company_name}}</p>
    </center>
@endif
<br>

<p>
{{ 'Date' }}: {{ date($date_settings) }} <br>
{{ 'Étiquette d\'actif' }}: {{ $item_tag }}<br>
{{ 'Modèle d\'actif' }}: {{ $item_model }}<br>
{{ 'Numéro de série' }}: {{ $item_serial }}
</p>


@if ($eula)
    <hr>
    {!!  $eula !!}
    <hr>
@endif


<p>
    {{ 'Date d\'attribution' }}: {{$check_out_date}}<br>
    {{ 'Attributaire' }}: {{$assigned_to}}<br>
    {{ 'Date d\'acceptation' }}: {{$accepted_date}}
</p>


@if ($signature!='')
<img src="{{ $signature }}" style="max-width: 600px; border-bottom: black solid 1px;">
@endif
</body>
</html>