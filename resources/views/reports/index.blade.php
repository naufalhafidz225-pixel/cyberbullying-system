<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cyberbullying System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/reports">
            Cyberbullying System
        </a>

        <div class="d-flex align-items-center">

            <span class="text-white me-3">
                Halo, {{ Auth::user()->name }}
            </span>

            <a href="/reports"
               class="btn btn-outline-light me-2">
                Home
            </a>

            <a href="/reports/create"
               class="btn btn-primary me-2">
                Add Report
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="btn btn-danger">
                    Logout
                </button>

            </form>

        </div>

    </div>
</nav>

<div class="container mt-5">

    <h1 class="mb-4 text-primary">
        Daftar Laporan Cyberbullying
    </h1>

    @foreach($reports as $report)

        <div class="card mb-3 shadow-sm">

            <div class="card-body">

                <h3>{{ $report->title }}</h3>

                <p>{{ $report->description }}</p>

                <a href="/reports/{{ $report->id }}"
                   class="btn btn-info">
                    Detail
                </a>

                <a href="/reports/{{ $report->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/reports/{{ $report->id }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    @endforeach

</div>

</body>
</html>