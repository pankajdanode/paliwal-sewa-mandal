<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<div class="max-w-3xl mx-auto bg-white p-6 mt-[100px] rounded-lg shadow space-y-6 " style="margin-top:150px;">
  <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
    <i class="fa-solid fa-file-circle-plus text-blue-600"></i> नया अहवाल जोड़ें
  </h2>

  <form id="reportForm" enctype="multipart/form-data" class="space-y-5">

    <!-- वित्तीय वर्ष -->
    <div>
      <label class="block text-gray-700 font-medium mb-1">वित्तीय वर्ष (YYYY-YYYY)*</label>
      <div
        class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
        <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
          <i class="fa-solid fa-calendar-days"></i>
        </span>
        <input type="text" name="fin_year" id="finYear" placeholder="2025-2026" required
          pattern="^(19|20)\d{2}-(19|20)\d{2}$" title="Format must be YYYY-YYYY (e.g., 2025-2026)"
          class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
      </div>
    </div>

    <!-- विवरण -->
    <div>
      <label class="block text-gray-700 font-medium mb-1">विवरण *</label>
      <div
        class="flex border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">

        <!-- Icon area (full height) -->
        <span class="flex items-center justify-center px-3 text-blue-500 bg-gray-50 h-auto border-r border-gray-300">
          <i class="fa-solid fa-pen"></i>
        </span>

        <!-- Textarea -->
        <textarea name="description" id="reportDesc" placeholder="अहवाल का विवरण दर्ज करें..." required
          class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400 min-h-[100px] resize-none"></textarea>
      </div>
    </div>


    <!-- फ़ाइल अपलोड -->
    <div>
      <label class="block text-gray-700 font-medium mb-1">फ़ाइल अपलोड करें (PDF)</label>
      <div
        class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
        <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
          <i class="fa-solid fa-file-pdf"></i>
        </span>
        <input type="file" name="file" id="reportFile" accept=".pdf" required
          class="w-full text-gray-700 px-3 py-2 outline-none file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 file:text-sm hover:file:bg-blue-100">
      </div>
      <div id="filePreview" class="mt-2 text-sm text-gray-600"></div>
    </div>

    <!-- Buttons -->
    <div class="flex justify-between items-center pt-3">
      <a href="/admin/users/annual_report" class="text-blue-600 hover:underline">
        <i class="fa-solid fa-arrow-left"></i> वापस जाएं
      </a>
      <button type="submit" id="saveBtn"
        style="position: relative; display: flex; align-items: center; gap: 6px; padding: 8px 16px; background-color: #16a34a; color: white; border-radius: 8px; cursor: pointer;">
        <span id="btnText"><i class="fa-solid fa-floppy-disk"></i> जतन करे</span>
        <i class="fa-solid fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
      </button>

    </div>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = '/admin/annual-reports.json';
    const form = document.getElementById('reportForm');
    const filePreview = document.getElementById('filePreview');

    form.addEventListener('submit', async e => {
      e.preventDefault();

      const btnText = document.getElementById('btnText');
      const btnLoader = document.getElementById('btnLoader');
      const saveBtn = document.getElementById('saveBtn');

      // Show loader, hide text
      btnText.style.display = 'none';
      btnLoader.style.display = 'inline-block';
      saveBtn.style.pointerEvents = 'none'; // disable button while saving

      const fd = new FormData(form);

      try {
        const res = await fetch(apiUrl, { method: 'POST', body: fd });
        const json = await res.json();

        if (json.message === 'Saved') {
          Swal.fire('✅ सफल!', 'अहवाल जोड़ा गया।', 'success').then(() => {
            window.location.href = '/admin/users/annual_report';
          });
        } else {
          Swal.fire('❌ Error', 'Failed to save.', 'error');
        }
      } catch (err) {
        Swal.fire('❌ Error', 'Something went wrong!', 'error');
      } finally {
        // Hide loader, show text
        btnText.style.display = 'inline';
        btnLoader.style.display = 'none';
        saveBtn.style.pointerEvents = 'auto';
      }
    });


    document.getElementById('reportFile').addEventListener('change', function () {
      const f = this.files[0];
      filePreview.innerHTML = f ? `<div><i class="fa-solid fa-file-pdf text-red-500"></i> ${f.name} (${Math.round(f.size / 1024)} KB)</div>` : '';
    });
  });
</script>