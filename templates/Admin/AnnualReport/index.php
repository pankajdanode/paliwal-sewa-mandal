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
                    <td colspan="6" class="px-4 py-3 text-gray-500">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<!-- <div id="reportModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <h2 id="modalTitle" class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fa-solid fa-file-circle-plus text-blue-600"></i> Add Report
        </h2>

        <form id="reportForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="reportId">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Financial Year</label>
                <input type="text"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none"
                    name="fin_year" id="finYear" required pattern="^(19|20)\d{2}-(19|20)\d{2}$"
                    title="Format must be YYYY-YYYY (e.g., 2025-2026)">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Description</label>
                <textarea
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none"
                    name="description" id="reportDesc" required title="Compulsary"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Upload File</label>
                <input type="file"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none"
                    name="file" id="reportFile"  accept=".pdf" required>
                <div id="filePreview" class="mt-2 text-sm text-gray-600"></div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" id="cancelBtn"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow">
                    <i class="fa-solid fa-xmark"></i> Cancel
                </button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                    <i class="fa-solid fa-floppy-disk"></i> Save
                </button>
            </div>
        </form>
    </div>
</div> -->
<!-- Modal -->
<div id="reportModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
    <h2 id="modalTitle" class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
      <i class="fa-solid fa-file-circle-plus text-blue-600 text-xl"></i> अहवाल जोड़ें
    </h2>

    <form id="reportForm" enctype="multipart/form-data" class="space-y-4">
      <input type="hidden" name="id" id="reportId">

      <!-- Financial Year -->
      <div class="relative ">
        <div class="bg-gray-100 absolute inset-y-0 left-0 rounded-lg border flex items-center p-3 pointer-events-none text-indigo-500">
          <i class="fa-solid fa-calendar"></i>
        </div>
        <input
          type="text"
          name="fin_year"
          id="finYear"
          required
          pattern="^(19|20)\d{2}-(19|20)\d{2}$"
          title="Format must be YYYY-YYYY (e.g., 2025-2026)"
          placeholder="वित्तीय वर्ष (YYYY-YYYY)*"
          class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none"
        />
      </div>

      <!-- Description -->
      <div class="relative">
        <div class="absolute top-0 left-0 min-h-[100px] flex items-start p-3 pointer-events-none text-indigo-500 rounded-lg border bg-gray-100">
          <i class="fa-solid fa-align-left mt-1"></i>
        </div>
        <textarea
          name="description"
          id="reportDesc"
          required
          placeholder="विवरण *"
          class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none min-h-[100px]"
        ></textarea>
      </div>

      <!-- Upload File -->
      <div class="relative">
        <div class="absolute inset-y-0 left-0 flex items-center p-3 pointer-events-none text-indigo-500 rounded-lg border bg-gray-100">
          <i class="fa-solid fa-file-pdf"></i>
        </div>
        <input
          type="file"
          name="file"
          id="reportFile"
          accept=".pdf"
          required
          class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm hover:file:bg-blue-100"
        />
        <div id="filePreview" class="mt-1 text-sm text-gray-600"></div>
      </div>

      <!-- Buttons -->
      <div class="flex justify-end gap-3 pt-2">
        <button
          type="button"
          id="cancelBtn"
          class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow flex items-center gap-1"
        >
          <i class="fa-solid fa-xmark"></i> रद्द करे
        </button>
        <button
          type="submit"
          class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow flex items-center gap-1"
        >
          <i class="fa-solid fa-floppy-disk"></i> जतन करे
        </button>
      </div>
    </form>
  </div>
</div>




<script>
    document.addEventListener('DOMContentLoaded', function () {
        const apiUrl = '/admin/annual-reports.json';
        const tableBody = document.querySelector('#reportsTable tbody');
        const modal = document.getElementById('reportModal');
        const modalTitle = document.getElementById('modalTitle');
        const reportForm = document.getElementById('reportForm');
        const showFormBtn = document.getElementById('showFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const loader = document.getElementById('loader');
        const filePreview = document.getElementById('filePreview');
        const saveBtn = reportForm.querySelector('button[type="submit"]');

        // Helpers
        const openModal = (title) => { modalTitle.innerHTML = title; modal.classList.remove('hidden'); };
        const closeModal = () => { modal.classList.add('hidden'); resetForm(); };
        const showLoader = () => loader.classList.remove('hidden');
        const hideLoader = () => loader.classList.add('hidden');

        const setBtnLoading = (btn, loading) => {
            if (loading) {
                btn.disabled = true;
                btn.dataset.original = btn.innerHTML;
                btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Processing...`;
            } else {
                btn.disabled = false;
                if (btn.dataset.original) btn.innerHTML = btn.dataset.original;
            }
        };

        function resetForm() {
            reportForm.reset();
            document.getElementById('reportId').value = '';
            filePreview.innerHTML = '';
            setBtnLoading(saveBtn, false);
        }

        async function loadReports() {
            showLoader();
            try {
                const res = await fetch(apiUrl);
                const data = await res.json();
                hideLoader();
                const reports = data.reports || [];
                if (reports.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 text-gray-500">No reports found.</td></tr>';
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
  ${r.file_url ? `<a download class="text-blue-600 hover:underline" href="${r.file_url}">
     Download</a>` : ''}
</td>

          <td class="px-4 py-2 border">${created}</td>
          <td class="px-4 py-2  space-x-2 flex ">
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
                tableBody.innerHTML = '<tr><td colspan="6" class="px-4 py-3 text-red-500">Error loading reports.</td></tr>';
            }
        }

        // Submit form
        reportForm.addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('reportId').value;
            const fd = new FormData(reportForm);

            let url = apiUrl;
            if (id) {
                url = `/admin/annual-reports/${id}.json`;
                fd.append('_method', 'PUT');
            }

            setBtnLoading(saveBtn, true);

            const res = await fetch(url, { method: 'POST', body: fd });
            const json = await res.json();

            setBtnLoading(saveBtn, false);

            if (json.message && (json.message === 'Saved' || json.message === 'Updated')) {
                Swal.fire('✅ Success', json.message, 'success');
                closeModal();
                loadReports();
            } else {
                Swal.fire('❌ Error', 'Failed to save report.', 'error');
            }
        });

        // File preview
        document.getElementById('reportFile').addEventListener('change', function () {
            const f = this.files[0];
            filePreview.innerHTML = f ? `<div><i class="fa-solid fa-file"></i> ${f.name} (${Math.round(f.size / 1024)} KB)</div>` : '';
        });

        // Edit
        window.editReport = async function (id) {
            const res = await fetch(`/admin/annual-reports/${id}.json`);
            const data = await res.json();
            const r = data.report;
            document.getElementById('reportId').value = r.id;
            document.getElementById('finYear').value = r.fin_year;
            document.getElementById('reportDesc').value = r.description || '';
            filePreview.innerHTML = r.file_url ? `<a href="${r.file_url}" target="_blank" class="text-blue-600 hover:underline"><i class="fa-solid fa-file"></i> Current File</a>` : '';
            openModal('<i class="fa-solid fa-pen text-yellow-500"></i> Edit Report');
        };

        // Delete
        window.deleteReport = function (id, btn) {
            Swal.fire({
                title: 'Delete?',
                text: "This will remove the report permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    setBtnLoading(btn, true);
                    const res = await fetch(`/admin/annual-reports/${id}.json`, {
                        method: 'POST',
                        body: new URLSearchParams({ _method: 'DELETE' })
                    });
                    const json = await res.json();
                    setBtnLoading(btn, false);
                    if (json.message === 'Deleted') {
                        Swal.fire('Deleted!', 'The report has been removed.', 'success');
                        loadReports();
                    } else {
                        Swal.fire('❌ Error', 'Delete failed.', 'error');
                    }
                }
            });
        };

        // Init
        showFormBtn.addEventListener('click', () => {
            openModal('<i class="fa-solid fa-file-circle-plus text-blue-600"></i> अहवाल जोड़ें');
        });
        cancelBtn.addEventListener('click', closeModal);

        loadReports();
    });
</script>