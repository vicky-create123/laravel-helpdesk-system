@extends('layouts.app')

@section('content')

<div class="container">

    <h2>{{ $ticket->title }}</h2>

    <div class="card mb-3">

        <div class="card-body">

            <p>
                <strong>Description:</strong>
                {{ $ticket->description }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($ticket->status) }}
            </p>

            <p>
                <strong>Priority:</strong>
                {{ ucfirst($ticket->priority) }}
            </p>

        </div>

    </div>

    {{-- Support Staff Status Update --}}
    @if(auth()->user()->role == 'support')

    <form action="{{ route('tickets.update', $ticket) }}"
          method="POST"
          class="mb-4">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-4">

                <select name="status"
                        class="form-control">

                    <option value="open">Open</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>

                </select>

            </div>

            <div class="col-md-2">

                <button class="btn btn-success">
                    Update
                </button>

            </div>

        </div>

    </form>

    @endif

    <h4>Comments</h4>

    @foreach($ticket->comments as $comment)

    <div class="card mb-2">

        <div class="card-body">

            <strong>
                {{ $comment->user->name }}
            </strong>

            <small class="text-muted">
                {{ $comment->created_at }}
            </small>

            <p>{{ $comment->comment }}</p>

        </div>

    </div>

    @endforeach

    {{-- Add Comment --}}
    <form action="{{ route('comments.store', $ticket) }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <textarea name="comment"
                      class="form-control"
                      placeholder="Enter Comment"></textarea>

        </div>

        <button class="btn btn-primary">
            Add Comment
        </button>

    </form>

</div>

@endsection