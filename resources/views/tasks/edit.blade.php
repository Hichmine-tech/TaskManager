@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Modifier une tâche</h2>

    <form action="{{ route('tasks.update', $task) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- Titre --}}
        <div class="mb-3">
            <label class="form-label">Titre</label>

            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title', $task->title) }}"
            >

            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
            >{{ old('description', $task->description) }}</textarea>

            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Statut --}}
        <div class="mb-3">
            <label class="form-label">Statut</label>

            <select name="status" class="form-control">

                <option value="pending"
                    {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                    En attente
                </option>

                <option value="in_progress"
                    {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                    En cours
                </option>

                <option value="completed"
                    {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                    Terminée
                </option>

            </select>

            @error('status')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Date limite --}}
        <div class="mb-3">
            <label class="form-label">Date limite</label>

            <input
                type="date"
                name="due_date"
                class="form-control"
                value="{{ old('due_date', $task->due_date) }}"
            >

            @error('due_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Enregistrer les modifications
        </button>

        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            Annuler
        </a>

    </form>

</div>

@endsection