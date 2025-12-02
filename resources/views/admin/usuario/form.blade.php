                <div class="row">
                            <label for="name" class="col-sm-2 col-form-label">{{ __('Nombre') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('nombre') ? ' has-danger' : '' }}">
                                <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre', isset($user->nombre) ? $user->nombre : '') }}" required autocomplete="nombre" autofocus>
                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            </div>
                    </div>

                        <div class="row">
                            <label for="email" class="col-sm-2 col-form-label">{{ __('E-Mail') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', isset($user->email) ? $user->email : '') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="password" class="col-sm-2 col-form-label">{{ __('Contraseña') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" value="" autocomplete="new-password">
                             @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="password-confirm" class="col-sm-2 col-form-label">{{ __('Confirmar Contraseña') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" value="" autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="rol" class="col-sm-2 col-form-label">{{ __('Rol') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('rol') ? ' has-danger' : '' }}">
                                    {{-- <input id="rol" value="usuario" type="text" class="form-control @error('name') is-invalid @enderror" name="rol" value="{{ old('rol') }}" required autocomplete="name" autofocus> --}}
                                    <select id='rol' name ="rol" class="form-control">
                                        <option selected disabled readonly>Seleccionar Rol</option>
                                        @foreach(['root','administrador','usuario'] as $rol)
                                        <option value="{{$rol}}">{{$rol }}</option>
                                        @endforeach
                                    </select>
                                    @error('rol')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="rol" class="col-sm-2 col-form-label">{{ __('Estado') }}</label>

                            <div class="col-sm-7">
                                <div class="form-group{{ $errors->has('rol') ? ' has-danger' : '' }}">

                                    <select id='estado' name ="estado" class="form-control">
                                        <option selected disabled readonly>Seleccionar estado</option>

                                        <option value="1" {{($user->activo == 1)?'selected':null}}>Aprobado</option>
                                        <option value="0" {{($user->activo == 0)?'selected':null}}>En espera de aprobacion</option>

                                    </select>
                                    @error('rol')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>






