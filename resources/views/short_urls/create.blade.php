<h2>Create Short URL</h2>

<form method="POST" action="/short-urls">
    @csrf

    <label>Original URL</label>
    <input type="url" name="original_url" required>

    <button type="submit">Create</button>
</form>
