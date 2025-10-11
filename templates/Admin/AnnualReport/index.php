<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-6xl mx-auto p-6 mt-[100px] h-[80vh]">

    <!-- Add Button -->
    <div class="flex justify-end mb-4">
        <button id="showFormBtn"
            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> अहवाल जोड़ें
        </button>
    </div>

    <!-- Loader -->
    <div id="loader" class="text-center my-4 hidden">
        <div class="w-8 h-8 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mx-auto"></div>
        <p class="text-gray-600 mt-2">लोड हो रहा है...</p>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-white border">
        <table id="reportsTable" class="min-w-full text-sm">
            <thead class="bg-[#cfe2ff] text-gray-700">
                <tr>
                    <th class="px-4 py-2 border font-bold text-md">Sr. No</th>
                    <th class="px-4 py-2 border">Financial Year</th>
                    <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">File</th>
                    <th class="px-4 py-2 border">Created</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-left">
                <tr>
                    <td colspan="6" class="px-4 py-3 text-gray-500">लोड हो रहा है...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const apiUrl = '/admin/annual-reports.json';
    const tableBody = document.querySelector('#reportsTable tbody');
    const loader = document.getElementById('loader');

    const showLoader = () => loader.classList.remove('hidden');
    const hideLoader = () => loader.classList.add('hidden');

    async function loadReports() {
        showLoader();
        try {
            const res = await fetch(apiUrl);
            const data = await res.json();
            hideLoader();

            const reports = data.reports || [];
            if (reports.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 text-gray-500">कोई रिपोर्ट नहीं मिली।</td></tr>';
                return;
            }

            let sn = 1;
            tableBody.innerHTML = reports.map(r => {
                let created = r.created_at ? new Date(r.created_at).toLocaleDateString('en-GB') : '';
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">${sn++}</td>
                        <td class="px-4 py-2 border text-nowrap">${r.fin_year}</td>
                        <td class="px-4 py-2 border">${r.description || ''}</td>
                        <td class="px-4 py-2 border">
                            ${r.file_url ? `<a download class="text-blue-600 hover:underline" href="${r.file_url}">डाउनलोड</a>` : ''}
                        </td>
                        <td class="px-4 py-2 border">${created}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded" onclick="editReport(${r.id})">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded" onclick="deleteReport(${r.id}, this)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            }).join('');
        } catch (err) {
            hideLoader();
            tableBody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 text-red-500">रिपोर्ट लोड करने में त्रुटि।</td></tr>';
        }
    }

    // Edit report
    window.editReport = function(id) {
        localStorage.setItem('id', id);
        window.location.href = '/admin/users/annual-report/edit';
    };

    // Delete report
    window.deleteReport = function(id, btn) {
        Swal.fire({
            title: 'मिटाना?',
            text: "इससे रिपोर्ट स्थायी रूप से हट जाएगी।",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'हाँ, मिटा दें!',
            cancelButtonText: 'रद्द करें'
        }).then(async (result) => {
            if (result.isConfirmed) {
                showLoader();
                try {
                    const res = await fetch(`/admin/annual-reports/${id}.json`, {
                        method: 'POST',
                        body: new URLSearchParams({ _method: 'DELETE' })
                    });
                    const json = await res.json();
                    hideLoader();
                    if (json.message === 'Deleted Successfully') {
                        Swal.fire('हटा दिया गया!', 'रिपोर्ट हटा दी गई है।', 'success');
                        loadReports();
                    } else {
                        Swal.fire('त्रुटि', 'रिपोर्ट हटाने में विफल।', 'error');
                    }
                } catch (err) {
                    hideLoader();
                    Swal.fire('त्रुटि', 'रिपोर्ट हटाने में त्रुटि।', 'error');
                }
            }
        });
    };

    // Add new report
    document.getElementById('showFormBtn').addEventListener('click', () => {
        window.location.href = '/admin/users/annual-report/add';
    });

    loadReports();
});
</script>
