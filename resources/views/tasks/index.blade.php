@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📋 Liste des tâches</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        + Nouvelle tâche
    </a>
</div>

<div class="card">
    <div class="card-body">

        @if($tasks->count() > 0)

            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $task->title }}</strong></td>
                            <td>{{ $task->description }}</td>
                            <td>{{ $task->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <p class="text-center">Aucune tâche trouvée 😢</p>
        @endif

    </div>
</div>

@endsection
