ñlkñkvvv
@extends('adminlte::page')

@section('title', 'PRINCIPAL')

@section('content_header')
    <h1>Principal</h1>
@stop


@section('content')

@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif











<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{ route('livewire.areas.create') }}" class="btn-btn-primary"> nuevo</a>
    </div>
  </div>
</div>
@php
$i=0;
@endphp

  @foreach($areas as $area)

   {{--}} @php 
    $i++;
    if ($i%2 == 0)  {
      echo '<tr>';
  
    echo $i;
    }@endphp--}}
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="..." class="d-block w-100" alt="...">
          <div class="carousel-caption d-none d-md-block">
            <h5>{{$area->area}}</h5>
            <p>Some representative placeholder content for the first slide.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="..." class="d-block w-100" alt="...">
          <div class="carousel-caption d-none d-md-block">
            <h5>Second slide label</h5>
            <p>Some representative placeholder content for the second slide.</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="..." class="d-block w-100" alt="...">
          <div class="carousel-caption d-none d-md-block">
            <h5>Third slide label</h5>
            <p>Some representative placeholder content for the third slide.</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
   
    </table> 
    </div>
</div>
      
  </div>
      @endforeach







@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
   
  
    @stop

@section('js')


      
      @endsection
