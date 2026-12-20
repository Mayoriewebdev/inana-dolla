@if(session('status'))
  <div class="flash-alert flash-alert--success" role="status">
    <span>{{ session('status') }}</span>
  </div>
@endif

@if($errors->any())
  <div class="flash-alert flash-alert--error" role="alert">
    @if($errors->count() === 1)
      <span>{{ $errors->first() }}</span>
    @else
      <ul>
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif
  </div>
@endif
