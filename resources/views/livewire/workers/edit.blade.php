<form action="{{ $register_url }}" method="post" style="width:100%">
    @csrf
<br><br>
  {{-- ci field --}}
  <div class="card" style="width: 25rem;">
     <div class="card-body">
  <div class="input-group mb-3">


    <input type="text" name="ci" class="form-control @error('ci') is-invalid @enderror"
           value="{{ old('ci') }}" placeholder="{{ __('ci') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('ci')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>


    {{-- Name field --}}
    <div class="input-group mb-3">
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}" placeholder="{{ __('nombre') }}" autofocus>

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

  {{-- surName field --}}
  <div class="input-group mb-3">
    <input type="text" name="surname" class="form-control @error('surname') is-invalid @enderror"
           value="{{ old('surname') }}" placeholder="{{ __('apellidos') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('surname')
        <span class="invalid-feedback" role="alert" style="WIDTH: 1550px; HEIGHT: 1250px">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

  {{-- sueldo field --}}
  <div class="input-group mb-3"  style="float=left;" >
    <input type="text" name="sueldo" class="form-control @error('sueldo') is-invalid @enderror"
           value="{{ old('sueldo') }}" placeholder="{{ __('sueldo') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('sueldo')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>
  {{-- cargo field --}}
  <div class="input-group mb-3">
    <input type="text" name="cargo" class="form-control @error('cargo') is-invalid @enderror"
           value="{{ old('cargo') }}" placeholder="{{ __('cargo') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('cargo')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

  {{-- address field --}}
  <div class="input-group mb-3">
    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address') }}" placeholder="{{ __('direccion') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('address')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

  {{-- contacts field --}}
  <div class="input-group mb-3">
    <input type="text" name="contacts" class="form-control @error('contacts') is-invalid @enderror"
           value="{{ old('contacts') }}" placeholder="{{ __('celular') }}" autofocus>

    <div class="input-group-append">
        <div class="input-group-text">
            <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
        </div>
    </div>

    @error('contacts')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

    {{-- Email field --}}
    <div class="input-group mb-3">
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}" placeholder="{{ __('adminlte::adminlte.email') }}">

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-envelope {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    {{-- Password field --}}
    <div class="input-group mb-3">
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
               placeholder="{{ __('adminlte::adminlte.password') }}">

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-lock {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>

        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    {{-- Confirm password field --}}
    <div class="input-group mb-3">
        <input type="password" name="password_confirmation"
               class="form-control @error('password_confirmation') is-invalid @enderror"
               placeholder="{{ __('adminlte::adminlte.retype_password') }}">

        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-lock {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>

        @error('password_confirmation')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
<form>
<div class="row">
<div class="col">
  <input type="text" class="form-control" placeholder="First name">
</div>
<div class="col">
  <input type="text" class="form-control" placeholder="Last name">
</div>
</div>
</form>

    {{-- Register button --}}
    <button type="submit" class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
        <span class="fas fa-user-plus"></span>
        {{ __('registrar') }}
    </button>
     </div>
  </div>
</form>
@stop

@section('auth_footer')
<p class="my-0">
    <a href="{{ $login_url }}">
        {{ __('login') }}
    </a>
</p>
@stop

