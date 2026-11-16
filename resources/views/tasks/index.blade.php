@extends('layouts.app')

@section('content')

<h2>Liste des tâches</h2>

<a href="{{ route('tasks.create') }}"
   class="btn btn-primary mb-3">
    Ajouter une tâche
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @foreach($tasks as $task)

        <tr>
            <td>{{ $task->id }}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->status }}</td>

            <td>
                <a href="{{ route('tasks.show', $task) }}"
                   class="btn btn-info btn-sm">
                    Voir
                </a>

                <a href="{{ route('tasks.edit', $task) }}"
                   class="btn btn-warning btn-sm">
                    Modifier
                </a>

                <form action="{{ route('tasks.destroy', $task) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Supprimer
                    </button>

                </form>
            </td>
        </tr>

        @endforeach

    </tbody>
</table>

@endsection