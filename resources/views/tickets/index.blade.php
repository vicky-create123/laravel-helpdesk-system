@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h2>Tickets</h2>

    <a href="{{ route('tickets.create') }}"
       class="btn btn-primary">

        Create Ticket

    </a>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-hover">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($tickets as $ticket)

                <tr>

                    <td>{{ $ticket->id }}</td>

                    <td>{{ $ticket->title }}</td>

                    <td>

                        <span class="badge bg-warning">

                            {{ ucfirst($ticket->priority) }}

                        </span>

                    </td>

                    <td>

                        <span class="badge bg-success">

                            {{ ucfirst($ticket->status) }}

                        </span>

                    </td>

                    <td>

                        <a href="{{ route('tickets.show', $ticket) }}"
                           class="btn btn-info btn-sm">

                            View

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection