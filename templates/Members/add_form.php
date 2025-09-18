<h2>Add New Member</h2>
<form action="/paliwal/paliwal/members.json" method="post" enctype="multipart/form-data">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Designation:</label><br>
    <input type="text" name="designation"><br><br>

    <label>Upload Image:</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit">Add Member</button>
</form>
