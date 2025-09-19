<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="container my-4" style="margin-top:150px;">
  <h1 class="text-center mb-4">📊 Annual Reports</h1>

  <button id="showFormBtn" class="btn btn-success mb-3">➕ Add Report</button>

  <!-- Add/Edit Form -->
  <form id="reportForm" class="card p-3 mb-3" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="id" id="reportId">

    <div class="mb-3">
      <label class="form-label">Financial Year</label>
      <input type="text" class="form-control" name="fin_year" id="finYear" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" id="reportDesc"></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Upload File</label>
      <input type="file" class="form-control" name="file" id="reportFile" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip">
      <div id="filePreview" class="mt-2"></div>
    </div>

    <button type="submit" class="btn btn-primary">💾 Save</button>
    <button type="button" id="cancelBtn" class="btn btn-secondary ms-2">❌ Cancel</button>
  </form>

  <!-- Loader -->
  <div id="loader" class="text-center my-3" style="display:none;">
    <div class="spinner-border text-primary" role="status"></div>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table id="reportsTable" class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Financial Year</th>
          <th>Description</th>
          <th>File</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr><td colspan="6" class="text-center">Loading...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const apiUrl = '/admin/annual-reports.json';
  const tableBody = document.querySelector('#reportsTable tbody');
  const reportForm = document.getElementById('reportForm');
  const showFormBtn = document.getElementById('showFormBtn');
  const cancelBtn = document.getElementById('cancelBtn');
  const loader = document.getElementById('loader');
  const filePreview = document.getElementById('filePreview');

  // Toggle form
  showFormBtn.addEventListener('click', () => { resetForm(); reportForm.style.display = 'block'; });
  cancelBtn.addEventListener('click', () => { resetForm(); reportForm.style.display = 'none'; });

  // Loader
  const showLoader = () => loader.style.display = 'block';
  const hideLoader = () => loader.style.display = 'none';

  // Reset form
  function resetForm() {
    reportForm.reset();
    document.getElementById('reportId').value = '';
    filePreview.innerHTML = '';
  }

  // Load Reports
  async function loadReports() {
    showLoader();
    try {
      const res = await fetch(apiUrl);
      const data = await res.json();
      hideLoader();
      const reports = data.reports || [];
      if (reports.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center">No reports found.</td></tr>';
        return;
      }
      tableBody.innerHTML = reports.map(r => `
        <tr>
          <td>${r.id}</td>
          <td>${r.fin_year}</td>
          <td>${r.description || ''}</td>
          <td>${r.file_url ? `<a target="_blank" href="${r.file_url}">Download</a>` : ''}</td>
          <td>${r.created_at || ''}</td>
          <td>
            <button class="btn btn-sm btn-warning" onclick="editReport(${r.id})">✏️ Edit</button>
            <button class="btn btn-sm btn-danger" onclick="deleteReport(${r.id})">🗑️ Delete</button>
          </td>
        </tr>
      `).join('');
    } catch (err) {
      hideLoader();
      tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading reports.</td></tr>';
    }
  }

  // Submit form
  reportForm.addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('reportId').value;
    const fd = new FormData(reportForm);

    let url = apiUrl;
    let method = 'POST';
    if (id) {
      url = `/admin/annual-reports/${id}.json`;
      fd.append('_method', 'PUT');
    }

    showLoader();
    const res = await fetch(url, { method: 'POST', body: fd });
    const json = await res.json();
    hideLoader();

    if (json.message && (json.message === 'Saved' || json.message === 'Updated')) {
      Swal.fire('✅ Success', json.message, 'success');
      reportForm.style.display = 'none';
      loadReports();
    } else {
      Swal.fire('❌ Error', 'Failed to save report.', 'error');
      console.log(json);
    }
  });

  // File preview before upload
  document.getElementById('reportFile').addEventListener('change', function () {
    const f = this.files[0];
    filePreview.innerHTML = f ? `<div>${f.name} (${Math.round(f.size/1024)} KB)</div>` : '';
  });

  // Expose edit/delete
  window.editReport = async function (id) {
    const res = await fetch(`/admin/annual-reports/${id}.json`);
    const data = await res.json();
    const r = data.report;
    document.getElementById('reportId').value = r.id;
    document.getElementById('finYear').value = r.fin_year;
    document.getElementById('reportDesc').value = r.description || '';
    filePreview.innerHTML = r.file_url ? `<a href="${r.file_url}" target="_blank">Current File</a>` : '';
    reportForm.style.display = 'block';
  };

  window.deleteReport = function (id) {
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
        showLoader();
        const res = await fetch(`/admin/annual-reports/${id}.json`, {
          method: 'POST',
          body: new URLSearchParams({ _method: 'DELETE' })
        });
        const json = await res.json();
        hideLoader();
        if (json.message === 'Deleted') {
          Swal.fire('Deleted!', 'The report has been removed.', 'success');
          loadReports();
        } else {
          Swal.fire('❌ Error', 'Delete failed.', 'error');
        }
      }
    });
  };

  loadReports();
});
</script>
