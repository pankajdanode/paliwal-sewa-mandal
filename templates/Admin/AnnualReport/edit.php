<?php
$this->assign('title', 'Edit Annual Report');
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-lg mx-auto mt-20 p-6 bg-white shadow rounded-lg" style="margin-top:150px;">

    <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
        <i class="fa-solid fa-pen text-yellow-500"></i> वार्षिक रिपोर्ट में बदलाव करें
    </h2>

    <form id="updateReportForm" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="id" id="reportId">

        <!-- Financial Year -->
        <div class="relative">
            <div
                class="bg-gray-100 absolute inset-y-0 left-0 rounded-lg border flex items-center p-3 pointer-events-none text-indigo-500">
                <i class="fa-solid fa-calendar"></i>
            </div>
            <input type="text" name="fin_year" id="finYear" required pattern="^(19|20)\d{2}-(19|20)\d{2}$"
                title="Format must be YYYY-YYYY (e.g., 2025-2026)" placeholder="वित्तीय वर्ष (YYYY-YYYY)*"
                class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none" />
        </div>

        <!-- Description -->
        <div class="relative">
            <div
                class="absolute top-0 left-0 min-h-[100px] flex items-start p-3 pointer-events-none text-indigo-500 rounded-lg border bg-gray-100">
                <i class="fa-solid fa-align-left mt-1"></i>
            </div>
            <textarea name="description" id="reportDesc" required placeholder="विवरण *"
                class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none min-h-[100px]"></textarea>
        </div>

        <!-- Upload File -->
        <!-- <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center p-3 pointer-events-none text-indigo-500 rounded-lg border bg-gray-100">
                <i class="fa-solid fa-file-pdf"></i>
            </div>
            <input type="file" name="file" id="reportFile" accept=".pdf"
                class="w-full pl-16 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm hover:file:bg-blue-100" />
            <div id="filePreview" class="mt-1 text-sm text-gray-600"></div>
        </div> -->
        <div
            class="relative flex items-center border border-gray-300 rounded-lg bg-white overflow-hidden focus-within:ring-2 focus-within:ring-indigo-500">
            <!-- Icon -->
            <div
                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-indigo-500 bg-gray-100 rounded-lg border p-3">
                <i class="fa-solid fa-file-arrow-up text-lg"></i>
            </div>

            <!-- File Input -->
            <input type="file" name="file" id="reportFile" accept=".pdf,.png,.jpg,.jpeg" class="w-full pl-16 pr-3 py-2 text-gray-700 placeholder-gray-400 outline-none 
             file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 
             file:bg-indigo-50 file:text-indigo-700 file:text-sm hover:file:bg-indigo-100" />

        </div>
        <div id="filePreview" class="mt-1 text-sm text-gray-600"></div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-2">
            <button type="submit" id="updateBtn"
                style="position: relative; display: flex; align-items: center; gap: 8px; padding: 8px 16px; background-color: #16a34a; color: white; border-radius: 8px; cursor: pointer;">
                <span id="btnText"><i class="fa-solid fa-floppy-disk"></i> बदलाव करें</span>
                <i class="fa-solid fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
            </button>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const form = document.getElementById('updateReportForm');
        const filePreview = document.getElementById('filePreview');
        const updateBtn = document.getElementById('updateBtn');

        // Get report id from localStorage
        const reportId = localStorage.getItem('id');
        if (!reportId) {
            Swal.fire('❌ Error', 'No report selected for editing', 'error');
            return;
        }
        document.getElementById('reportId').value = reportId;

        // Fetch existing report data
        try {
            const res = await fetch(`/admin/annual-reports/${reportId}.json`);
            const data = await res.json();
            const r = data.report;
            document.getElementById('finYear').value = r.fin_year;
            document.getElementById('reportDesc').value = r.description || '';
            filePreview.innerHTML = r.file_url ? `<a href="${r.file_url}" target="_blank" class="text-blue-600 hover:underline"><i class="fa-solid fa-file"></i> Current File</a>` : '';
        } catch (err) {
            Swal.fire('❌ Error', 'Failed to load report data', 'error');
        }

        // File preview
        document.getElementById('reportFile').addEventListener('change', function () {
            const f = this.files[0];
            filePreview.innerHTML = f ? `<div><i class="fa-solid fa-file"></i> ${f.name} (${Math.round(f.size / 1024)} KB)</div>` : '';
        });

        // Submit update
        form.addEventListener('submit', async e => {
            e.preventDefault();

            const fd = new FormData(form);
            fd.append('_method', 'PUT');

            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');
            const updateBtn = document.getElementById('updateBtn');

            // Show loader, hide text, disable button
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline-block';
            updateBtn.style.pointerEvents = 'none';
            updateBtn.style.opacity = '0.7';

            try {
                const res = await fetch(`/admin/annual-reports/${reportId}.json`, { method: 'POST', body: fd });
                const json = await res.json();

                if (json.message === 'Updated') {
                    Swal.fire('✅ सफलता', 'रिपोर्ट सफलतापूर्वक अपडेट की गई', 'success').then(() => {
                        localStorage.removeItem('id');
                        window.location.href = '/admin/users/annual_report';
                    });
                } else {
                    Swal.fire('❌ Error', 'रिपोर्ट अपडेट करने में विफल', 'error');
                }
            } catch (err) {
                Swal.fire('❌ Error', 'Network error', 'error');
            } finally {
                // Hide loader, show text, enable button
                btnText.style.display = 'inline';
                btnLoader.style.display = 'none';
                updateBtn.style.pointerEvents = 'auto';
                updateBtn.style.opacity = '1';
            }
        });

    });
</script>