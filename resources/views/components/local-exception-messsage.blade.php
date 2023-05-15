@if(App::isLocal() && $exception instanceof Exception)
    <p>{{ $exception->getMessage() }}</p>
@elseif($message ?? '')
    <p>{{ $message }}</p>
@endif
