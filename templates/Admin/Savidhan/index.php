<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="max-w-6xl mx-auto p-6 h-[80vh] mt-[100px]">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">


        <!-- Search -->
        <div class="flex items-center mb-4 gap-2">
            <input id="searchInput" type="text" placeholder="Search users..."
                class="border rounded-lg px-3 py-2 w-72" />
            <button id="resetSearch" class="bg-gray-600 text-white px-3 py-2 rounded-lg">Reset</button>
        </div>

        <button id="showFormBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Add</button>
    </div>


    <!-- Table -->
    <div class="overflow-x-auto">
        <table id="savidhanTable" class="min-w-full border border-gray-200 shadow-md rounded-lg">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-left">Sr. No</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Subtitle</th>
                    <th class="px-4 py-2 text-left">File</th>
                    <th class="px-4 py-2 text-left">Created</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-left"></tbody>
        </table>
        <p id="noDataMsg" class="hidden text-center text-gray-500 py-4">No records available</p>
    </div>
</div>

<!-- Modal -->
<div id="formModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-96 shadow-lg">
        <h2 class="text-xl font-bold mb-4" id="modalTitle">Add Record</h2>
        <form id="savidhanForm" enctype="multipart/form-data">
            <input type="hidden" id="recordId" name="id" />

            <label class="block mb-2">Title:</label>
            <input type="text" id="title" name="title" required class="border w-full p-2 rounded mb-3"
                title="Compulsary Fields">

            <label class="block mb-2">Subtitle:</label>
            <input type="text" id="subtitle" name="subtitle" class="border w-full p-2 rounded mb-3" required
                title="Compulsary Fields">

            <label class="block mb-2">Upload File:</label>
            <input type="file" id="file" name="file" class="border w-full p-2 rounded mb-4" required accept=".pdf"
                title="Accept Only pdf file">

            <div class="flex justify-end gap-2">
                <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
                <button type="submit" id="saveBtn" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    const apiUrl = "/admin/savidhan.json";

    // Load all records
    function loadSavidhan() {
        fetch(apiUrl)
            .then(res => res.json())
            .then(data => {
                const tbody = document.querySelector("#savidhanTable tbody");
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
                    tr.className = "border-b hover:bg-blue-50 cursor-pointer transition";

                    // format created date
                    let createdDate = row.created_at ? new Date(row.created_at).toLocaleDateString("en-GB") : "";

                    tr.innerHTML = `
          <td class="px-4 py-2 border">${index + 1}</td>
          <td class="px-4 py-2 border">${row.title}</td>
          <td class="px-4 py-2 border">${row.subtitle ?? ''}</td>
          <td class="px-4 py-2 border">${row.file_url ? `<a href="${row.file_url}" class="text-blue-600 underline" target="_blank">View</a>` : ''}</td>
          <td class="px-4 py-2 border">${createdDate}</td>
          <td class="px-4 py-2 text-center flex gap-2">
            <button onclick="editRecord(${row.id}, '${row.title}', '${row.subtitle}', '${row.file_url ?? ''}')" 
              class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
              <i class="fa fa-edit"></i>
            </button>
            <button onclick="deleteRecord(${row.id})" 
              class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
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
        document.getElementById("modalTitle").innerText = "Add Record";
    });
    document.getElementById("cancelBtn").addEventListener("click", () => {
        modal.classList.add("hidden");
        document.getElementById("savidhanForm").reset();
        document.getElementById("recordId").value = "";
    });

    // Add/Edit
    document.getElementById("savidhanForm").addEventListener("submit", function (e) {
        e.preventDefault();
        const id = document.getElementById("recordId").value;
        let formData = new FormData(this);
        let url = id ? `/admin/savidhan/edit/${id}.json` : `/admin/savidhan/add.json`;

        const saveBtn = document.getElementById("saveBtn");
        saveBtn.innerHTML = `<i class="fa fa-spinner fa-spin"></i> Saving...`;
        saveBtn.disabled = true;

        fetch(url, { method: "POST", body: formData })
            .then(res => res.json())
            .then(res => {
                Swal.fire("Success", res.message, "success");
                loadSavidhan();
                modal.classList.add("hidden");
                this.reset();
            })
            .finally(() => {
                saveBtn.innerHTML = "Save";
                saveBtn.disabled = false;
            });
    });

    // Edit
    function editRecord(id, title, subtitle, file_url) {
        modal.classList.remove("hidden");
        document.getElementById("modalTitle").innerText = "Edit Record";
        document.getElementById("recordId").value = id;
        document.getElementById("title").value = title;
        document.getElementById("subtitle").value = subtitle;
    }

    // Delete
    function deleteRecord(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "This will be deleted permanently!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/savidhan/${id}.json`, { method: "DELETE" })
                    .then(res => res.json())
                    .then(res => {
                        Swal.fire("Deleted!", res.message, "success");
                        loadSavidhan();
                    });
            }
        });
    }

    // Search filter
    document.getElementById("searchInput").addEventListener("keyup", function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#savidhanTable tbody tr");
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
        document.querySelectorAll("#savidhanTable tbody tr").forEach(r => r.style.display = "");
        document.getElementById("noDataMsg").classList.add("hidden");
    });

    // Initial Load
    loadSavidhan();
</script>