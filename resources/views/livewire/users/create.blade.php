@extends('adminlte::page', ['auth_type' => 'register'])

@php($login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login'))
@php($register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register'))

@if (config('adminlte.use_route_url', false))
    @php($login_url = $login_url ? route($login_url) : '')
    @php($register_url = $register_url ? route($register_url) : '')
@else
    @php($login_url = $login_url ? url($login_url) : '')
    @php($register_url = $register_url ? url($register_url) : '')
@endif


@section('content')

@section('auth_header', __('Registrar nuevo usuario'))
<div class='container'style="width:100%">
    <br>
    <div class='row'>
        <div class='col-md'>
            <div role="tabpanel">
                <ul class="nav nav-tabs" role="tablist"style="width:100%">
                    <li role="presentation" class="active"><a href="#section1" aria-controls="" data-toggle='tab'
                            role="tab">trabajador</a></li>
                    <li role="presentation"><a href="#profile" aria-controls="" data-toggle='tab'
                            role="tab">Usuarios</a></li>


                </ul>

                <div class="tab-content"style="width:100%">
                    <div role="tabpanel" class="tab-pane " id="section1">

                        <div class="row">
                            <div class="col-sm">
                                <div class="card">
                                    @include('livewire.workers.create')



                                </div>
                            </div>
                        </div>
                    </div>






                    <div role="tabpanel" class="tab-pane " id="profile" style="width:100%">.

                        <div class="card" style="width: 18rem;">
                            <div class="card-body">







                                {!! Form::open(['route' => 'livewire.users.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}
                                @csrf
                                <br><br>
                                {{-- ci field --}}
                                <div class="card" style="width: 25rem;">
                                    <div class="card-body">
                                        <div class="input-group mb-3">


                                            <input type="text" name="ci"
                                                class="form-control @error('ci') is-invalid @enderror"
                                                value="{{ old('ci') }}" placeholder="{{ __('ci') }}" autofocus>



                                            @error('ci')
                                            @enderror
                                        </div>


                                        {{-- Name field --}}
                                        <div class="input-group mb-3">
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                value="{{ old('name') }}" placeholder="{{ __('nombre') }}" autofocus>

                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- surName field --}}
                                        <div class="input-group mb-3">
                                            <input type="text" name="surname"
                                                class="form-control @error('surname') is-invalid @enderror"
                                                value="{{ old('surname') }}" placeholder="{{ __('apellidos') }}"
                                                autofocus>



                                            @error('surname')
                                                <span class="invalid-feedback" role="alert"
                                                    style="WIDTH: 1550px; HEIGHT: 1250px">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- sueldo field --}}
                                        <div class="input-group mb-3" style="float=left;">
                                            <input type="text" name="sueldo"
                                                class="form-control @error('sueldo') is-invalid @enderror"
                                                value="{{ old('sueldo') }}" placeholder="{{ __('sueldo') }}" autofocus>


                                            @error('sueldo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        {{-- cargo field --}}
                                        <div class="input-group mb-3">
                                            <input type="text" name="cargo"
                                                class="form-control @error('cargo') is-invalid @enderror"
                                                value="{{ old('cargo') }}" placeholder="{{ __('cargo') }}"
                                                autofocus>



                                            @error('cargo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- address field --}}
                                        <div class="input-group mb-3">
                                            <input type="text" name="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                value="{{ old('address') }}" placeholder="{{ __('direccion') }}"
                                                autofocus>



                                            @error('address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- contacts field --}}
                                        <div class="input-group mb-3">
                                            <input type="text" name="contacts"
                                                class="form-control @error('contacts') is-invalid @enderror"
                                                value="{{ old('contacts') }}" placeholder="{{ __('celular') }}"
                                                autofocus>


                                            @error('contacts')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- Email field --}}
                                        <div class="input-group mb-3">
                                            <input type="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}"
                                                placeholder="{{ __('adminlte::adminlte.email') }}">



                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        {{-- Password field --}}
                                        <div class="input-group mb-3">
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="{{ __('adminlte::adminlte.password') }}">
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
                                            @error('password_confirmation')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        @foreach ($roles as $role)
                                            <br> {!! Form::checkbox('roles[]', $role->id, null, ['class' => 'mr-1']) !!}
                                            {{ $role->name }}
                                        @endforeach

                                        {{-- Register button --}}
                                        <button type="submit"
                                            class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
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



                        </div>
                    </div>
                </div>
            </div>







        </div>
    </div>
</div>
</div>

</div>
