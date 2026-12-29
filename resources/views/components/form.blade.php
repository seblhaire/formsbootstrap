<form id="{{ $id }}" novalidate="novalidate" action="{{ $action }}" method="{{ $method }}">
    <input type="hidden" id="_token" name="_token" value="{{ $csrf }}" />
    {{ $slot }}
</form>