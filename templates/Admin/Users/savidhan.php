<div style="max-width:1100px;margin:20px auto;padding:10px; margin-top: 150px;">
    <h1>Savidhan Management</h1>

    <!-- Add Form -->
    <button id="showFormBtn">+ Add New</button>
    <div id="formContainer" style="display:none; margin-top:20px;">
        <form id="savidhanForm" enctype="multipart/form-data">
            <input type="hidden" id="recordId" name="id" />

            <label>Title:</label><br>
            <input type="text" id="title" name="title" required><br><br>

            <label>Subtitle:</label><br>
            <input type="text" id="subtitle" name="subtitle"><br><br>

            <label>Upload File:</label><br>
            <input type="file" id="file" name="file"><br><br>

            <button type="submit">Save</button>
            <button type="button" id="cancelBtn">Cancel</button>
        </form>
    </div>

    <!-- Data Table -->
    <table border="1" width="100%" id="savidhanTable" style="margin-top:20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>File</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script>
const apiUrl = "/admin/savidhan.json";

// Load all records
function loadSavidhan() {
    fetch(apiUrl)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#savidhanTable tbody");
            tbody.innerHTML = "";
            data.data.forEach(row => {
                let tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${row.id}</td>
                    <td>${row.title}</td>
                    <td>${row.subtitle ?? ''}</td>
                    <td>${row.file_url ? `<a href="${row.file_url}" target="_blank">View File</a>` : ''}</td>
                    <td>${row.created_at ?? ''}</td>
                    <td>
                        <button onclick="editRecord(${row.id}, '${row.title}', '${row.subtitle}', '${row.file_url ?? ''}')">Edit</button>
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
    document.getElementById("savidhanForm").reset();
    document.getElementById("recordId").value = "";
});

// Add / Edit record
document.getElementById("savidhanForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const id = document.getElementById("recordId").value;

    let formData = new FormData(this);

    let method = id ? "POST" : "POST"; // CakePHP expects POST for file upload
    let url = id ? `/admin/savidhan/edit/${id}.json` : `/admin/savidhan/add.json`;

    fetch(url, {
        method: method,
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);
        loadSavidhan();
        document.getElementById("savidhanForm").reset();
        document.getElementById("formContainer").style.display = "none";
    });
});

// Edit
function editRecord(id, title, subtitle, file_url) {
    document.getElementById("formContainer").style.display = "block";
    document.getElementById("recordId").value = id;
    document.getElementById("title").value = title;
    document.getElementById("subtitle").value = subtitle;
}

// Delete
function deleteRecord(id) {
    if (!confirm("Are you sure?")) return;
    fetch(`/admin/savidhan/${id}.json`, { method: "DELETE" })
        .then(res => res.json())
        .then(res => {
            alert(res.message);
            loadSavidhan();
        });
}

// Load data on page load
loadSavidhan();
</script>
