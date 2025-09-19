<div style="max-width:1100px;margin:20px auto;padding:10px; margin-top: 150px;">
    <h1>News Management</h1>

    <!-- Add Form -->
    <button id="showFormBtn">+ Add News</button>
    <div id="formContainer" style="display:none; margin-top:20px;">
        <form id="newsForm" enctype="multipart/form-data">
            <input type="hidden" id="recordId" name="id" />

            <label>Title:</label><br>
            <input type="text" id="title" name="title" required><br><br>

            <label>Upload Image:</label><br>
            <input type="file" id="file" name="file"><br><br>

            <button type="submit">Save</button>
            <button type="button" id="cancelBtn">Cancel</button>
        </form>
    </div>

    <!-- Data Table -->
    <table border="1" width="100%" id="newsTable" style="margin-top:20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Image</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script>
const apiUrl = "/admin/news.json";

// Load all records
function loadNews() {
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#newsTable tbody");
            tbody.innerHTML = "";
            data.data.forEach(row => {
                let tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${row.id}</td>
                    <td>${row.title}</td>
                    <td>${row.image_url ? `<img src="${row.image_url}" width="80">` : ''}</td>
                    <td>${row.created ?? ''}</td>
                    <td>
                        <button onclick="editRecord(${row.id}, '${row.title}')">Edit</button>
                        <button onclick="deleteRecord(${row.id})">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        });
}

// Show form
document.getElementById("showFormBtn").addEventListener("click", () => {
    document.getElementById("formContainer").style.display = "block";
});
document.getElementById("cancelBtn").addEventListener("click", () => {
    document.getElementById("formContainer").style.display = "none";
    document.getElementById("newsForm").reset();
    document.getElementById("recordId").value = "";
});

// Add / Edit record
document.getElementById("newsForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const id = document.getElementById("recordId").value;
    let formData = new FormData(this);

    let url = id ? `/admin/news/edit/${id}.json` : `/admin/news/add.json`;

    fetch(url, {
        method: "POST", // use POST for both add & edit (file upload)
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);
        loadNews();
        document.getElementById("newsForm").reset();
        document.getElementById("formContainer").style.display = "none";
    });
});

// Edit
function editRecord(id, title) {
    document.getElementById("formContainer").style.display = "block";
    document.getElementById("recordId").value = id;
    document.getElementById("title").value = title;
}

// Delete
function deleteRecord(id) {
    if (!confirm("Are you sure?")) return;
    fetch(`/admin/news/${id}.json`, { method: "DELETE" })
        .then(res => res.json())
        .then(res => {
            alert(res.message);
            loadNews();
        });
}

// Load data on page load
loadNews();
</script>
