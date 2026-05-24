@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Support Staff Dashboard</h2>

        <a href="{{ route('tickets.index') }}"
           class="btn btn-dark">

            Manage Tickets

        </a>

    </div>

    <div class="row">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <h5>Total Tickets</h5>

                    <h1 class="text-primary">
                        {{ $totalTickets }}
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <h5>Pending</h5>

                    <h1 class="text-warning">
                        {{ $pendingTickets }}
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <h5>Resolved</h5>

                    <h1 class="text-success">
                        {{ $resolvedTickets }}
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <h5>Open</h5>

                    <h1 class="text-danger">
                        {{ $openTickets }}
                    </h1>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection