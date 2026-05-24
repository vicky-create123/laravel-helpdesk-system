@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Create Ticket</h2>

    <form action="{{ route('tickets.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>Title</label>

            <input type="text"
                   name="title"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label>Description</label>

            <textarea name="description"
                      class="form-control"></textarea>

        </div>

        <div class="mb-3">

            <label>Priority</label>

            <select name="priority"
                    class="form-control">

                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>

            </select>

        </div>

        <button class="btn btn-primary">
            Submit Ticket
        </button>

    </form>

</div>

@endsection