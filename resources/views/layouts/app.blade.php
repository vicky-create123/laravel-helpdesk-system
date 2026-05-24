<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>IT Helpdesk System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-light">

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold"
               href="/dashboard">

                IT Helpdesk

            </a>

            <form method="POST"
      action="{{ route('logout') }}">

    @csrf

    <button class="btn btn-danger">

        Logout

    </button>

</form>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/dashboard">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/tickets">

                            Tickets

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/tickets/create">

                            Create Ticket

                        </a>

                    </li>

                </ul>

                <div class="d-flex align-items-center text-white">

                    <span class="me-3">

                        {{ auth()->user()->name }}

                        ({{ auth()->user()->role }})

                    </span>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button class="btn btn-danger btn-sm">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </nav>

    <!-- Main Content -->

    <div class="container mt-4">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        @yield('content')

    </div>

</body>

</html>