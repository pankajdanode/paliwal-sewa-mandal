<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="max-w-6xl mx-auto p-6 h-[80vh] mt-[100px]">
    <!-- हेडर -->
    <div class="flex justify-between items-center mb-6">
        <!-- खोज -->
        <div class="flex items-center mb-4 gap-2">
            <input id="searchInput" type="text" placeholder="उपयोगकर्ता खोजें..."
                class="border rounded-lg px-3 py-2 w-72" />
            <button id="resetSearch" class="bg-gray-600 text-white px-3 py-2 rounded-lg">रीसेट</button>
        </div>

        <button id="showFormBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + जोड़ें
        </button>
    </div>

    <!-- तालिका -->
    <div class="overflow-x-auto">
        <table id="savidhanTable" class="min-w-full border border-gray-200 shadow-md rounded-lg">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-left">क्रमांक</th>
                    <th class="px-4 py-2 text-left">शीर्षक</th>
                    <th class="px-4 py-2 text-left">उपशीर्षक</th>
                    <th class="px-4 py-2 text-left">फ़ाइल</th>
                    <th class="px-4 py-2 text-left">सिर्जित दिनांक</th>
                    <th class="px-4 py-2 text-center">क्रियाएँ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-left"></tbody>
        </table>
        <p id="noDataMsg" class="hidden text-center text-gray-500 py-4">कोई रिकॉर्ड उपलब्ध नहीं है</p>
    </div>
</div>

<script>
    const apiUrl = "/admin/savidhan.json";

    // सभी रिकॉर्ड लोड करें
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

                    let createdDate = row.created_at ? new Date(row.created_at).toLocaleDateString("en-GB") : "";

                    tr.innerHTML = `
                        <td class="px-4 py-2 border">${index + 1}</td>
                        <td class="px-4 py-2 border">${row.title}</td>
                        <td class="px-4 py-2 border">${row.subtitle ?? ''}</td>
                        <td class="px-4 py-2 border">${row.file_url ? `<a href="${row.file_url}" class="text-blue-600 underline" target="_blank">देखें</a>` : ''}</td>
                        <td class="px-4 py-2 border">${createdDate}</td>
                        <td class="px-4 py-2 text-center flex gap-2">
                            <button onclick="editRecord(${row.id})" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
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

    // Add button
    document.getElementById("showFormBtn").addEventListener("click", () => {
        window.location.href = "/admin/users/savidhan/add"; // अलग पेज पर नेविगेट करें
    });

    // Edit button
    window.editRecord = function (id) {
        localStorage.setItem('id', id);
        window.location.href = '/admin/users/savidhan/edit'; // अलग पेज पर नेविगेट करें
    };

    // Delete
    function deleteRecord(id) {
        Swal.fire({
            title: "क्या आप सुनिश्चित हैं?",
            text: "यह स्थायी रूप से हट जाएगा!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "हाँ, हटाएँ!"
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/savidhan/${id}.json`, { method: "DELETE" })
                    .then(res => res.json())
                    .then(res => {
                        Swal.fire("हटाया गया!", "सफलतापूर्वक मिटाया गया", "success");
                        loadSavidhan();
                    });
            }
        });
    }

    // खोज फ़िल्टर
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

    // प्रारंभिक लोड
    loadSavidhan();
</script>
