@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Dashboard</h2>

    <div class="row">

        <div class="col-md-3">

            <div class="card bg-primary text-white mb-3">

                <div class="card-body">

                    <h4>Total Tickets</h4>

                    <h2>{{ $totalTickets }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-warning text-white mb-3">

                <div class="card-body">

                    <h4>Pending</h4>

                    <h2>{{ $pendingTickets }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-success text-white mb-3">

                <div class="card-body">

                    <h4>Resolved</h4>

                    <h2>{{ $resolvedTickets }}</h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card bg-danger text-white mb-3">

                <div class="card-body">

                    <h4>Open</h4>

                    <h2>{{ $openTickets }}</h2>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection