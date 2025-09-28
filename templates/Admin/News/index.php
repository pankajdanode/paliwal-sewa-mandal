<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-6xl mx-auto p-6 mt-[100px] h-[80vh] bg-white">
    <!-- Header -->
    <div class="flex justify-between items-center mb-2">
        <!-- Search -->
        <div class="flex items-center gap-2 mb-4">
            <input id="searchInput" type="text" placeholder="Search news..." class="border rounded-lg px-3 py-2 w-72" />
            <button id="resetSearch" class="bg-gray-600 text-white px-3 py-2 rounded-lg hover:bg-gray-700">
                Reset
            </button>
        </div>
        <button id="showFormBtn"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i class="fa fa-plus"></i> Add News
        </button>
    </div>



    <!-- Data Table -->
    <div class="overflow-x-auto border">
        <table id="newsTable" class="min-w-full border-collapse">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-left">Sr. No</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Image</th>
                    <th class="px-4 py-2 text-left">Created</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y"></tbody>
        </table>
        <p id="noDataMsg" class="hidden text-center text-gray-500 py-4">No records found</p>
    </div>
</div>

<!-- Modal -->
<div id="formModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 shadow-lg">
        <h2 class="text-xl font-bold mb-4" id="modalTitle">Add News</h2>
        <form id="newsForm" enctype="multipart/form-data">
            <input type="hidden" id="recordId" name="id" />

            <label class="block mb-2">Title:</label>
            <input type="text" id="title" name="title" required class="border w-full p-2 rounded mb-3">

            <label class="block mb-2">Upload Image:</label>
            <input type="file" id="file" name="file" class="border w-full p-2 rounded mb-4" accept="image/*" required>

            <div class="flex justify-end gap-2">
                <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
                <button type="submit" id="saveBtn" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    const apiUrl = "/admin/news.json";

    // Load all records
    function loadNews() {
        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                const tbody = document.querySelector("#newsTable tbody");
                const noDataMsg = document.getElementById("noDataMsg");
                tbody.innerHTML = "";

                if (!data.data || data.data.length === 0) {
                    noDataMsg.classList.remove("hidden");
                    return;
                } else {
                    noDataMsg.classList.add("hidden");
                }

                data.data.forEach((row, index) => {
                    let tr = document.createElement("tr");
                    tr.className = "hover:bg-blue-50 transition";

                    let createdDate = row.created ? new Date(row.created).toLocaleDateString("en-GB") : "";

                    tr.innerHTML = `
          <td class="px-4 py-2 border">${index + 1}</td>
          <td class="px-4 py-2 border">${row.title}</td>
          <td class="px-4 py-2 border">${row.image_url ? `<img src="${row.image_url}" class="h-12 rounded shadow">` : ''}</td>
          <td class="px-4 py-2 border">${createdDate}</td>
          <td class="px-4 py-2 border text-center space-x-2">
            <button onclick="editRecord(${row.id}, '${row.title}')" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
              <i class="fa fa-edit"></i>
            </button>
            <button onclick="deleteRecord(${row.id})" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
              <i class="fa fa-trash"></i>
            </button>
          </td>
        `;
                    tbody.appendChild(tr);
                });
            });
    }

    // Modal Show/Hide
    const modal = document.getElementById("formModal");
    document.getElementById("showFormBtn").addEventListener("click", () => {
        modal.classList.remove("hidden");
        document.getElementById("modalTitle").innerText = "Add News";
        document.getElementById("newsForm").reset();
        document.getElementById("recordId").value = "";
    });
    document.getElementById("cancelBtn").addEventListener("click", () => {
        modal.classList.add("hidden");
    });

    // Add/Edit submit
    document.getElementById("newsForm").addEventListener("submit", function (e) {
        e.preventDefault();
        const id = document.getElementById("recordId").value;
        let formData = new FormData(this);
        let url = id ? `/admin/news/edit/${id}.json` : `/admin/news/add.json`;

        const saveBtn = document.getElementById("saveBtn");
        saveBtn.innerHTML = `<i class="fa fa-spinner fa-spin"></i> Saving...`;
        saveBtn.disabled = true;

        fetch(url, { method: "POST", body: formData })
            .then(res => res.json())
            .then(res => {
                Swal.fire("Success", res.message, "success");
                loadNews();
                modal.classList.add("hidden");
                this.reset();
            })
            .catch(() => Swal.fire("Error", "Something went wrong", "error"))
            .finally(() => {
                saveBtn.innerHTML = "Save";
                saveBtn.disabled = false;
            });
    });

    // Edit
    function editRecord(id, title) {
        modal.classList.remove("hidden");
        document.getElementById("modalTitle").innerText = "Edit News";
        document.getElementById("recordId").value = id;
        document.getElementById("title").value = title;
    }

    // Delete with SweetAlert
    function deleteRecord(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "This record will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then(result => {
            if (result.isConfirmed) {
                Swal.showLoading();
                fetch(`/admin/news/${id}.json`, { method: "DELETE" })
                    .then(res => res.json())
                    .then(res => {
                        Swal.fire("Deleted!", res.message, "success");
                        loadNews();
                    })
                    .catch(() => Swal.fire("Error", "Delete failed", "error"));
            }
        });
    }

    // Search filter
    document.getElementById("searchInput").addEventListener("keyup", function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#newsTable tbody tr");
        let visible = 0;
        rows.forEach(r => {
            let text = r.innerText.toLowerCase();
            if (text.includes(filter)) {
                r.style.display = "";
                visible++;
            } else {
                r.style.display = "none";
            }
        });
        document.getElementById("noDataMsg").classList.toggle("hidden", visible !== 0);
    });
    document.getElementById("resetSearch").addEventListener("click", () => {
        document.getElementById("searchInput").value = "";
        document.querySelectorAll("#newsTable tbody tr").forEach(r => r.style.display = "");
        document.getElementById("noDataMsg").classList.add("hidden");
    });

    // Initial load
    loadNews();
</script>