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
            <input id="searchInput" type="text" placeholder="समाचार खोजें..."
                class="border rounded-lg px-3 py-2 w-72" />
            <button id="resetSearch" class="bg-gray-600 text-white px-3 py-2 rounded-lg hover:bg-gray-700">
                रीसेट
            </button>
        </div>
        <button id="showFormBtn"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i class="fa fa-plus"></i> नया समाचार जोड़ें
        </button>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto border">
        <table id="newsTable" class="min-w-full border-collapse">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-left">क्रम संख्या</th>
                    <th class="px-4 py-2 text-left">शीर्षक</th>
                    <th class="px-4 py-2 text-left">इमेज</th>
                    <th class="px-4 py-2 text-left">सृजन तिथि</th>
                    <th class="px-4 py-2 text-center">क्रियाएँ</th>
                </tr>
            </thead>
            <tbody class="divide-y"></tbody>
        </table>
        <p id="noDataMsg" class="hidden text-center text-gray-500 py-4">कोई रिकॉर्ड नहीं मिला</p>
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
                            <button onclick="editReport(${row.id})" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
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

    // Redirect to add page
    document.getElementById("showFormBtn").addEventListener("click", () => {
        window.location.href = '/admin/users/news/add';
    });

    // Delete with SweetAlert
    function deleteRecord(id) {
        Swal.fire({
            title: "क्या आप सुनिश्चित हैं?",
            text: "यह रिकॉर्ड स्थायी रूप से हटा दिया जाएगा!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "हाँ, हटाएँ",
            cancelButtonText: "रद्द करें"
        }).then(result => {
            if (result.isConfirmed) {
                Swal.showLoading();
                fetch(`/admin/news/${id}.json`, { method: "DELETE" })
                    .then(res => res.json())
                    .then(res => {
                        Swal.fire("हटाया गया!", "सफलतापूर्वक मिटाया गया", "success");
                        loadNews();
                    })
                    .catch(() => Swal.fire("त्रुटि", "हटाने में विफल", "error"));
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

    // Redirect to edit page
    window.editReport = function (id) {
        localStorage.setItem('id', id);
        window.location.href = '/admin/users/news/edit';
    };
</script>