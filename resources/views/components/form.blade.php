<form id="{{ $id }}" novalidate="novalidate" action="{{ $action }}" method="{{ $method }}"
@if (count($additionalElements) >0)
    @foreach ($additionalElements as $key => $value)
        {{ $key }}="{!! $value !!}"
    @endforeach
@endif
>
    <input type="hidden" id="_token" name="_token" value="{{ $csrf }}" />
    {{ $slot }}
</form>
/*
{!! FormFacade::defaultForm($varname) !!}
*/