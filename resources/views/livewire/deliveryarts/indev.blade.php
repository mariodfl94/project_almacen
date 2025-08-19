@php
    $m=App\Models\deliveryart::select('devs.id')
      ->join('devs', 'deliveryarts.id', '=', 'devs.id_delivery')
     ->where('deliveryarts.id','=',$tool->id)->first();
    //  SELECT * FROM deliveryarts INNER JOIN devs ON deliveryarts.id = devs.id_delivery;
      if (empty($m)) {
@endphp
                                <button type="button" class="btn btn-success" data-toggle="modal"
                                    data-target="#modal-edit-customers{{ $tool->id }}">
                                    Devolver
                                </button>

                                {{-- modal de insercion devolucion --}}



                                <!-- Modal imoprtacion excel-->
                                <div class="modal fade" id="modal-edit-customers{{ $tool->id }}" tabindex="-1"
                                    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <!--formulario-->
                                            <h5>Registrar Devolución {{ $tool->id }}</h5>
                                            <hr>
                                            {!! Form::open(['url' => 'storev/' . $tool->id, 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}
                                            <div class="form-row">
                                                <div class="form-group col-md-10">
                                                    {!! Form::label('date_dev', 'Fecha Devolución:', ['class' => 'negrita']) !!}
                                                    {!! Form::date('date_dev', null, [
                                                        'class' => 'form-control',
                                                        'placeholder' => 'fecha',
                                                        'required' => 'required',
                                                    ]) !!}
                                                    @error('date_dev')
                                                        <span class='text-danger'>{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <br>
                                                {!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
                                                <br>
                                                {{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...', 'cols' => 100, 'rows' => 5]) }}
                                                {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
                                                {!! Form::close() !!}
                                              
                                                <!--fin formuklarios-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- fin --}}
        @php                    
      }else{
        echo"DEVUELTO";
      }@endphp