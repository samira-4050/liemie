@extends('layouts.dashboard')

@section('title', 'Modifier un soin')
@section('page-title', 'Modifier un soin')

@section('content')

    @if ($errors->any())
        <div style="background:#fee2e2; color:#b91c1c; padding:12px; border-radius:10px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/soins/{{ $soin->id }}" class="crud-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Libellé</label>
            <input type="text" name="libelle" value="{{ $soin->libelle }}">
        </div>

        <div class="form-group">
            <label>Type de soin</label>
            <input type="text" name="type_soin" value="{{ $soin->type_soin }}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ $soin->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
@endsection