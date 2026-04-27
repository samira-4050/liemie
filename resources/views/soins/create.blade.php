@extends('layouts.dashboard')

@section('title', 'Ajouter un soin')
@section('page-title', 'Ajouter un soin')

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

    <form method="POST" action="/soins" class="crud-form">
        @csrf

        <div class="form-group">
            <label>Libellé</label>
            <input type="text" name="libelle" value="{{ old('libelle') }}">
        </div>

        <div class="form-group">
            <label>Type de soin</label>
            <input type="text" name="type_soin" value="{{ old('type_soin') }}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
@endsection