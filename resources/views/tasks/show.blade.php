@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Détails de la tâche</h3>
        </div>

        <div class="card-body">

            <h4 class="mb-3">
                {{ $task->title }}
            </h4>

            <hr>

            <p>
                <strong>ID :</strong>
                {{ $task->id }}
            </p>

            <p>
                <strong>Description :</strong>
                {{ $task->description ?? 'Aucune description' }}
            </p>

            <p>
                <strong>Statut :</strong>

                @if($task->status == 'pending')
                    <span class="badge bg-warning text-dark">
                        En attente
                    </span>

                @elseif($task->status == 'in_progress')
                    <span class="badge bg-info text-dark">
                        En cours
                    </span>

                @else
                    <span class="badge bg-success">
                        Terminée
                    </span>
                @endif

            </p>

            <p>
                <strong>Date limite :</strong>
                {{ $task->due_date ?? 'Non définie' }}
            </p>

            <p>
                <strong>Créée le :</strong>
                {{ $task->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Dernière modification :</strong>
                {{ $task->updated_at->format('d/m/Y H:i') }}
            </p>

            <hr>

            <a href="{{ route('tasks.edit', $task) }}"
               class="btn btn-warning">
                Modifier
            </a>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-secondary">
                Retour à la liste
            </a>

        </div>

    </div>

</div>

@endsection