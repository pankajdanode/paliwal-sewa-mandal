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
                    <td colspan="10" class="text-center">Loading...</td>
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
    const apiUrl = 'http://localhost:8765/admin/karyakarini'; // ✅ base URL (no .json here)
    const baseUrl = 'http://localhost:8765';

    const showFormBtn = document.getElementById('showFormBtn');
    const memberForm = document.getElementById('memberForm');
    const cancelBtn = document.getElementById('cancelBtn');
    const memberId = document.getElementById('memberId');
    const memberName = document.getElementById('memberName');
    const memberDesignation = document.getElementById('memberDesignation');
    const memberCity = document.getElementById('memberCity');
    const memberValidTill = document.getElementById('memberValidTill');
    const memberPermanent = document.getElementById('memberPermanent');
    const memberImage = document.getElementById('memberImage');
    const memberKaryakarini = document.getElementById('memberKaryakarini');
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
        memberCity.value = '';
        memberValidTill.value = '';
        memberPermanent.value = '0';
        memberImage.value = '';
        memberKaryakarini.value = '';
        previewImg.src = '';
        previewBox.style.display = 'none';
    }

    // show/hide loader
    function showLoader() { loader.style.display = 'block'; }
    function hideLoader() { loader.style.display = 'none'; }

    // fetch & render
    function loadMembers() {
        showLoader();
        fetch(apiUrl + '.json')
            .then(resp => resp.json())
            .then(data => {
                hideLoader();
                const members = data.data || [];
                if (members.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="10" class="text-center">No members found.</td></tr>';
                    return;
                }
                tableBody.innerHTML = members.map(m => {
                    const created = m.created_at ? (new Date(m.created_at)).toLocaleString() : '';
                    let img = '';
                    if (m.image_url) {
                        const fullPath = m.image_url.startsWith('/')
                            ? baseUrl + m.image_url
                            : m.image_url;
                        img = `<img src="${escapeAttr(fullPath)}" style="max-width:80px;border-radius:4px;box-shadow:0 1px 3px rgba(0,0,0,0.2);">`;
                    }
                    return `
                        <tr>
                            <td>${escapeHtml(m.id)}</td>
                            <td>${escapeHtml(m.name)}</td>
                            <td>${escapeHtml(m.designation || '')}</td>
                            <td>${img}</td>
                            <td>${escapeHtml(created)}</td>
                            <td>${escapeHtml(m.city || '')}</td>
                            <td>${m.valid_till ? escapeHtml(new Date(m.valid_till).toLocaleDateString()) : ''}</td>
                            <td>${m.is_permanent_member == 1 ? '✅ Yes' : '❌ No'}</td>
                            <td>${escapeHtml(m.karyakarini || '')}</td>
                            <td>
                                <button onclick="editMember(${m.id}, '${escapeAttr(m.name)}', '${escapeAttr(m.designation || '')}', '${escapeAttr(m.city || '')}', '${escapeAttr(m.valid_till || '')}', ${m.is_permanent_member}, '${escapeAttr(m.image_url || '')}', '${escapeAttr(m.karyakarini || '')}')" class="btn btn-warning btn-sm">✏️ Edit</button>
                                <button onclick="deleteMember(${m.id})" class="btn btn-danger btn-sm">🗑️ Delete</button>
                            </td>
                        </tr>
                    `;
                }).join('');
            })
            .catch(err => {
                hideLoader();
                console.error(err);
                tableBody.innerHTML = '<tr><td colspan="10" class="text-center text-danger">Error loading members.</td></tr>';
            });
    }

    // add/edit form submit
    memberForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(memberForm);
        const id = memberId.value;

        let url = apiUrl + '.json';
        let method = 'POST';
        if (id) { // editing
            url = apiUrl + '/' + id + '.json';
            method = 'PUT';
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
    window.editMember = function (id, name, designation, city, validTill, isPermanent, imageUrl, karyakarini) {
        memberId.value = id;
        memberName.value = name;
        memberDesignation.value = designation;
        memberCity.value = city;
        memberValidTill.value = validTill ? new Date(validTill).toISOString().split('T')[0] : '';
        memberPermanent.value = isPermanent;
        memberKaryakarini.value = karyakarini || '';
        memberForm.style.display = 'block';
        if (imageUrl) {
            const fullPath = imageUrl.startsWith('/') ? baseUrl + imageUrl : imageUrl;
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
                fetch(apiUrl + '/' + id + '.json', { method: 'DELETE' })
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
