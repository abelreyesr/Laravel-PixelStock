{{-- PLANTILLA DE FITXA: mostra un sol objecte. El controlador li passa $element --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">{{ $producte->nom }}</h1>
    @if(!$producte->actiu)
        <h1 class="h3 mb-3 text-danger">DESACTIVAT</h1>
        <a href="{{ route('productes.enable', $producte) }}" class="btn btn-sm btn-outline-success">Activar</a>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">SKU</dt>
                <dd class="col-sm-9">{{ $producte->sku}}</dd>
                <hr/>
                <dt class="col-sm-3">NOM</dt>
                <dd class="col-sm-9">{{ $producte->nom }}</dd>
                <hr/>
                <dt class="col-sm-3">PLATAFORMA</dt>
                <dd class="col-sm-9">{{ $producte->plataforma }}</dd>
                <hr/>
                <dt class="col-sm-3">PREU VENDA</dt>
                <dd class="col-sm-9">{{ $producte->preu_venda }}</dd>
                <hr/>
                <dt class="col-sm-3">CATEGORIA</dt>
                <dd class="col-sm-9">{{ $producte->categoria_id }}</dd>
            </dl>
        </div>
    </div>

    {{-- Accions: un enllaç amb aspecte de botó per cada ruta --}}
    {{-- <a href="{{ route('elements.edit', $element) }}" class="btn btn-primary">Editar</a> --}}
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Tornar</a>
@endsection
