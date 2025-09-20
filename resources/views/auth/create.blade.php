<form action="{{ route('upload.foto') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Upload Foto Kandidat:</label><br>
    <input type="file" name="photo" required><br><br>
    <button type="submit">Upload</button>
</form>
