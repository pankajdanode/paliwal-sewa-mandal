<div style="max-width:1100px;margin:20px auto;padding:10px;font-family:Arial, sans-serif;">
  <h1 style="text-align:center;margin-bottom:20px;">👥 Members List</h1>

  <button id="showFormBtn" style="margin:10px 0;padding:10px 18px;background:#28a745;color:#fff;font-weight:bold;border:none;border-radius:6px;cursor:pointer;box-shadow:0 2px 4px rgba(0,0,0,0.2);">
    ➕ Add Member
  </button>

  <!-- Hidden form -->
  <form id="memberForm" style="display:none;margin:15px 0;padding:20px;border:1px solid #ddd;border-radius:8px;background:#f9f9f9;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
    <input type="hidden" name="id" id="memberId">
    <label>Name:<br>
      <input type="text" name="name" id="memberName" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px;">
    </label><br>
    <label>Designation:<br>
      <input type="text" name="designation" id="memberDesignation" style="width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px;">
    </label><br>
    <label>Profile Image:<br>
      <input type="file" name="image" id="memberImage" accept="image/*" style="margin:8px 0;">
      <div id="previewBox" style="margin-top:10px;display:none;">
        <img id="previewImg" src="" style="max-width:150px;border-radius:6px;box-shadow:0 2px 4px rgba(0,0,0,0.2);">
      </div>
    </label><br>
    <button type="submit" style="padding:10px 18px;background:#007bff;color:#fff;font-weight:bold;border:none;border-radius:6px;cursor:pointer;">
      💾 Save
    </button>
    <button type="button" id="cancelBtn" style="padding:10px 18px;margin-left:8px;background:#6c757d;color:#fff;font-weight:bold;border:none;border-radius:6px;cursor:pointer;">
      ❌ Cancel
    </button>
  </form>

  <!-- Loader -->
  <div id="loader" style="display:none;text-align:center;margin:20px 0;">
    <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." style="width:60px;">
  </div>

  <table id="membersTable" style="width:100%;border-collapse:collapse;margin-top:20px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
    <thead>
      <tr style="background:#007bff;color:#fff;text-align:left;">
        <th style="padding:10px;border:1px solid #ddd;">ID</th>
        <th style="padding:10px;border:1px solid #ddd;">Name</th>
        <th style="padding:10px;border:1px solid #ddd;">Designation</th>
        <th style="padding:10px;border:1px solid #ddd;">Photo</th>
        <th style="padding:10px;border:1px solid #ddd;">Created At</th>
        <th style="padding:10px;border:1px solid #ddd;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <tr><td colspan="6" style="padding:12px;text-align:center;">Loading...</td></tr>
    </tbody>
  </table>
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
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(m.designation||'')}</td>
              <td style="padding:8px;border:1px solid #ddd;">${img}</td>
              <td style="padding:8px;border:1px solid #ddd;">${escapeHtml(created)}</td>
              <td style="padding:8px;border:1px solid #ddd;">
                <button onclick="editMember(${m.id}, '${escapeAttr(m.name)}', '${escapeAttr(m.designation||'')}', '${escapeAttr(m.image_url||'')}')" style="background:#ffc107;border:none;padding:6px 10px;border-radius:4px;cursor:pointer;">✏️ Edit</button>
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
  memberForm.addEventListener('submit', function(e) {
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
  window.editMember = function(id, name, designation, imageUrl) {
    memberId.value = id;
    memberName.value = name;
    memberDesignation.value = designation;
    memberForm.style.display = 'block';
    if (imageUrl) {
      const fullPath = imageUrl.startsWith('/img') ? baseUrl + imageUrl : imageUrl;
      previewImg.src = fullPath;
      previewBox.style.display = 'block';
    }
  };

  // delete member
  window.deleteMember = function(id) {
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
