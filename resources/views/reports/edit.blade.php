<h1>Edit Laporan</h1>

<form action="/reports/{{ $report->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $report->title }}">
    <br><br>

    <textarea name="description">{{ $report->description }}</textarea>
    <br><br>

    <button type="submit">Update</button>
</form>