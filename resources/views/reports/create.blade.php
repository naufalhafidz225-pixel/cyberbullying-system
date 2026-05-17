<!DOCTYPE html>
<html>
<head>
    <title>Tambah Laporan</title>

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

    <div class="card shadow">

        <div class="card-body">

            <h1 class="mb-4 text-primary">
                Tambah Laporan
            </h1>

            <form action="/reports" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Judul Laporan
                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Masukkan judul laporan">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Isi Laporan
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Tulis laporan cyberbullying"></textarea>

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="/reports" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>