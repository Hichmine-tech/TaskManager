@extends('layouts.app')

@section('content')

<h2>Ajouter une tâche</h2>

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Statut</label>

        <select name="status" class="form-control">

            <option value="pending">En attente</option>
            <option value="in_progress">En cours</option>
            <option value="completed">Terminée</option>

        </select>
    </div>

    <div class="mb-3">
        <label>Date limite</label>
        <input type="date" name="due_date" class="form-control">
    </div>

    <button class="btn btn-success">
        Enregistrer
    </button>

</form>

@endsection