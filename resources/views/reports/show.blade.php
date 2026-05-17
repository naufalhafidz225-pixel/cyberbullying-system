<!DOCTYPE html>
<html>
<head>
    <title>Detail Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="/reports">
            Cyberbullying System
        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow mb-4">

        <div class="card-body">

            <h1 class="text-primary">
                {{ $report->title }}
            </h1>

            <p class="mt-3">
                {{ $report->description }}
            </p>

        </div>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <h3 class="mb-4">
                Komentar
            </h3>

            <form action="/reports/{{ $report->id }}/comments" method="POST">

                @csrf

                <div class="mb-3">

                    <textarea name="comment"
                              class="form-control"
                              rows="3"
                              placeholder="Tulis komentar"></textarea>

                </div>

                <button type="submit" class="btn btn-primary">
                    Kirim Komentar
                </button>

            </form>

            <hr>

            @foreach($report->comments as $comment)

                <div class="alert alert-light border">

                    {{ $comment->comment }}

                </div>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>