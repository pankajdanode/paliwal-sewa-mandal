<h2 class="text-2xl font-bold mb-4">Add Savidhan Record</h2>

<form method="POST" action="/admin/savidhan/add.json" enctype="multipart/form-data" class="space-y-4">
    <label>Title</label>
    <input type="text" name="title" class="border p-2 rounded w-full" required>

    <label>Subtitle</label>
    <input type="text" name="subtitle" class="border p-2 rounded w-full">

    <label>Upload File (PDF)</label>
    <input type="file" name="file" class="border p-2 rounded w-full" accept=".pdf" required>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
