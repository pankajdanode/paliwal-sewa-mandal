<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<div class="container my-4" style="margin-top: 150px;">
  <h1 class="text-center mb-4">👥 Members List</h1>

  <button id="showFormBtn" class="btn btn-success mb-3">➕ Add Member</button>

  <form id="memberForm" class="card p-3 mb-3" style="display:none;">
    <input type="hidden" name="id" id="memberId">

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" class="form-control" name="name" id="memberName" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Designation</label>
      <input type="text" class="form-control" name="designation" id="memberDesignation">
    </div>

    <div class="mb-3">
      <label class="form-label">City</label>
      <input type="text" class="form-control" name="city" id="memberCity">
    </div>

    <div class="mb-3">
      <label class="form-label">Valid Till</label>
      <input type="date" class="form-control" name="valid_till" id="memberValidTill">
    </div>

    <div class="mb-3">
      <label class="form-label">Permanent Member</label>
      <select class="form-select" name="is_permanent_member" id="memberPermanent">
        <option value="0">No</option>
        <option value="1">Yes</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Profile Image</label>
      <input type="file" class="form-control" name="image" id="memberImage" accept="image/*">
      <div id="previewBox" class="mt-2" style="display:none;">
        <img id="previewImg" class="img-thumbnail" style="max-width:150px;">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Karyakarini</label>
      <input type="number" class="form-control" name="karyakarini" id="memberKaryakarini" required>
    </div>


    <button type="submit" class="btn btn-primary">💾 Save</button>
    <button type="button" id="cancelBtn" class="btn btn-secondary ms-2">❌ Cancel</button>
  </form>

  <div id="loader" class="text-center my-3" style="display:none;">
    <div class="spinner-border text-primary" role="status"></div>
  </div>

  <div class="table-responsive">
    <table id="membersTable" class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Designation</th>
          <th>Photo</th>
          <th>Created At</th>
          <th>City</th>
          <th>Valid Till</th>
          <th>Permanent</th>
          <th>Karyakarini</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="9" class="text-center">Loading...</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#membersTable tbody');
    const apiUrl = 'http://localhost/paliwal/paliwal/members'; // adjust if needed
    const baseUrl = 'http://localhost/paliwal/paliwal'; // for image URLs

    const showFormBtn = document.getElementById('showFormBtn');
    const memberForm = document.getElementById('memberForm');
    const cancelBtn = document.getElementById('cancelBtn');
    const memberId = document.getElementById('memberId');
    const memberName = document.getElementById('memberName');
    const memberDesignation = document.getElementById('memberDesignation');
    const memberImage = document.getElementById('memberImage');
    const previewBox = document.getElementById('previewBox');
    const previewImg = document.getElementById('previewImg');
    const loader = document.getElementById('loader');

    // toggle add form
    showFormBtn.addEventListener('click', () => {
      resetForm();
      memberForm.style.display = 'block';
    });

    cancelBtn.addEventListener('click', () => {
      resetForm();
      memberForm.style.display = 'none';
    });

    // preview image
    memberImage.addEventListener('change', function () {
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
          previewImg.src = e.target.result;
          previewBox.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
      }
    });

    function resetForm() {
      memberId.value = '';
      memberName.value = '';
      memberDesignation.value = '';
      memberImage.value = '';
      previewImg.src = '';
      previewBox.style.display = 'none';
      memberKaryakarini.value = '';
    }

    // show/hide loader
    function showLoader() { loader.style.display = 'block'; }
    function hideLoader() { loader.style.display = 'none'; }

    // fetch & render
    function loadMembers() {
      showLoader();
      fetch(apiUrl)
        .then(resp => resp.json())
        .then(data => {
          hideLoader();
          const members = data.members || [];
          console.log("members", members[0].is_permanent_menber);
          if (members.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" style="padding:12px;text-align:center;">No members found.</td></tr>';
            return;
          }
          tableBody.innerHTML = members.map(m => {
            const created = m.created_at ? (new Date(m.created_at)).toLocaleString() : '';
            let img = '';
            if (m.image_url) {
              const fullPath = m.image_url.startsWith('/img') ? baseUrl + m.image_url : m.image_url;
              img = `<img src="${escapeAttr(fullPath)}" style="max-width:80px;border-radius:4px;box-shadow:0 1px 3px rgba(0,0,0,0.2);">`;
            }
            return `
            <tr>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.id)}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.name)}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.designation || '')}</td>
              <td style="padding:8px;border:1px solid #ddd;">${img}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(created)}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.city || '')}</td>
              <td style="padding:8px;border:1px solid #ddd;">${m.valid_till ? escapeHtml(new Date(m.valid_till).toLocaleDateString()) : ''}</td>
              <td style="padding:8px;border:1px solid #ddd;">${m.is_permanent_menber == 1 ? '✅ Yes' : '❌ No'}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.karyakarini || '')}</td>
              <td style="padding:8px;border:1px solid #ddd;">
                <button onclick="editMember(${m.id}, '${escapeAttr(m.name)}', '${escapeAttr(m.designation || '')}', '${escapeAttr(m.image_url || '')}')" style="background:#ffc107;border:none;padding:6px 10px;border-radius:4px;cursor:pointer;">✏️ Edit</button>
                <button onclick="deleteMember(${m.id})" style="background:#dc3545;color:#fff;border:none;padding:6px 10px;border-radius:4px;cursor:pointer;">🗑️ Delete</button>
              </td>
            </tr>
          `;
          }).join('');
        })
        .catch(err => {
          hideLoader();
          console.error(err);
          tableBody.innerHTML = '<tr><td colspan="6" style="padding:12px;text-align:center;color:#900;">Error loading members.</td></tr>';
        });
    }

    // add/edit form submit
    memberForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(memberForm);
      const id = memberId.value;

      let url = apiUrl;
      let method = 'POST';
      if (id) { // editing
        url = apiUrl + '/' + id;
        method = 'POST';
        formData.append('_method', 'PUT');
      }

      showLoader();
      fetch(url, { method: method, body: formData })
        .then(resp => resp.json())
        .then(data => {
          hideLoader();
          if (data.error || data.errors) {
            Swal.fire('❌ Error', 'Something went wrong while saving.', 'error');
          } else {
            Swal.fire('✅ Success', id ? 'Member updated!' : 'Member added!', 'success');
            resetForm();
            memberForm.style.display = 'none';
            loadMembers();
          }
        })
        .catch(err => {
          hideLoader();
          console.error(err);
          Swal.fire('❌ Error', 'Failed to save member.', 'error');
        });
    });

    // edit member
    window.editMember = function (id, name, designation, imageUrl, karyakarini) {
      memberId.value = id;
      memberName.value = name;
      memberDesignation.value = designation;
      memberKaryakarini.value = karyakarini || '';
      memberForm.style.display = 'block';
      if (imageUrl) {
        const fullPath = imageUrl.startsWith('/img') ? baseUrl + imageUrl : imageUrl;
        previewImg.src = fullPath;
        previewBox.style.display = 'block';
      }
    };

    // delete member
    window.deleteMember = function (id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently delete the member.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          showLoader();
          fetch(apiUrl + '/' + id, {
            method: 'POST',
            body: new URLSearchParams({ _method: 'DELETE' })
          })
            .then(resp => resp.json())
            .then(data => {
              hideLoader();
              Swal.fire('Deleted!', data.message || 'Member has been deleted.', 'success');
              loadMembers();
            })
            .catch(err => {
              hideLoader();
              console.error(err);
              Swal.fire('❌ Error', 'Failed to delete member.', 'error');
            });
        }
      });
    };

    function escapeHtml(str) {
      if (str == null) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }
    function escapeAttr(str) { return escapeHtml(str); }

    loadMembers();
  });
</script>