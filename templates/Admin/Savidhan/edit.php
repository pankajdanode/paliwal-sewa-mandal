<h2 class="text-2xl font-bold mb-4">Edit Savidhan Record</h2>

<form method="POST" action="/admin/savidhan/edit/<?= $savidhan->id ?>.json" enctype="multipart/form-data" class="space-y-4">
    <label>Title</label>
    <input type="text" name="title" value="<?= h($savidhan->title) ?>" class="border p-2 rounded w-full" required>

    <label>Subtitle</label>
    <input type="text" name="subtitle" value="<?= h($savidhan->subtitle) ?>" class="border p-2 rounded w-full">

    <label>Current File</label>
    <?php if (!empty($savidhan->file_url)): ?>
        <a href="<?= $savidhan->file_url ?>" target="_blank" class="text-blue-600 underline">View PDF</a>
    <?php endif; ?>

    <label>Upload New File (optional)</label>
    <input type="file" name="file" class="border p-2 rounded w-full" accept=".pdf">

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
