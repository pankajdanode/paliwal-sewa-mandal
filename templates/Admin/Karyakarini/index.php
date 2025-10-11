<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-6xl mx-auto p-6 mt-[80px] h-[80vh]">


    <!-- Tabs -->
    <div class="mb-4 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
            <li><a href="#" data-tab="all"
                    class="tab-link inline-block p-4 text-blue-600 border-b-2 border-blue-600">All Members</a></li>
            <li><a href="#" data-tab="current"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">Current Karyakarini</a></li>
            <li><a href="#" data-tab="karyakarini"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">Karyakarini</a></li>
            <li><a href="#" data-tab="permanent"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">Permanent Members</a></li>
        </ul>
    </div>
    <!-- Header -->
    <div class="flex justify-between items-center">

        <!-- Search -->
        <div class="mb-4">
            <input id="searchInput" type="text" placeholder=" Search members..."
                class="w-full px-4 py-2 border rounded shadow-sm focus:ring focus:ring-blue-300">
        </div>
        <button id="showFormBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            <i class="fas fa-user-plus"></i> Add Member
        </button>
    </div>

    <!-- Tables -->
    <div id="tab-all" class="tab-content"></div>
    <div id="tab-current" class="tab-content hidden"></div>
    <div id="tab-karyakarini" class="tab-content hidden"></div>
    <div id="tab-permanent" class="tab-content hidden"></div>
</div>

<!-- Modal -->
<div id="memberModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6">
        <h2 id="modalTitle" class="text-xl font-semibold mb-4">Add Member</h2>
        <form id="memberForm" enctype="multipart/form-data" class="grid grid-cols-3 gap-4">
            <input type="hidden" id="memberId" name="id">

            <div>
                <label class="block font-medium">Name</label>
                <input type="text" id="memberName" name="name" required class="w-full border rounded px-3 py-2">
            </div>

            <!-- <div>
                <label class="block font-medium">Designation</label>
                <input type="text" id="memberDesignation" name="designation" class="w-full border rounded px-3 py-2"
                    required>
            </div> -->
            <div>
                <label class="block font-medium">Designation</label>
                <select id="memberDesignation" name="designation" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Select Designation --</option>
                    <option value="अध्यक्ष">अध्यक्ष</option>
                    <option value="उपाधयक्ष">उपाधयक्ष</option>
                    <option value="उपाधयक्ष(महिला)">उपाधयक्ष(महिला)</option>
                    <option value="कोषाध्यक्ष">कोषाध्यक्ष</option>
                    <option value="मंत्री(सचिव)">मंत्री(सचिव)</option>
                    <option value="सह-कोषाध्यक्ष">सह-कोषाध्यक्ष</option>
                    <option value="उपमंत्री">उपमंत्री</option>
                    <option value="छात्रमंत्री">छात्रमंत्री</option>
                    <option value="निर्देशक">निर्देशक</option>
                    <option value="Sadasya">सदस्य</option>
                </select>
            </div>


            <div>
                <label class="block font-medium">City</label>
                <input type="text" id="memberCity" name="city" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block font-medium">Valid Till</label>
                <input type="date" id="memberValidTill" name="valid_till" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Permanent</label>
                <select id="memberPermanent" name="is_permanent_member" class="w-full border rounded px-3 py-2"
                    required>
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Karyakarini</label>
                <input type="number" id="memberKaryakarini" name="karyakarini" required
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="col-span-2">
                <label class="block font-medium">Profile Image</label>
                <input type="file" id="memberImage" name="image" accept="image/*"
                    class="w-full border rounded px-3 py-2" required>
                <div id="previewBox" class="mt-2 hidden max-h-36 overflow-auto border p-1 rounded">
                    <img id="previewImg" class="max-w-full h-auto rounded shadow">
                </div>

            </div>

            <div class="col-span-2 flex justify-end mt-4">
                <button type="button" id="cancelBtn"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit"
                    class="ml-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const apiUrl = 'http://localhost:8765/admin/karyakarini'; // ✅ same as bootstrap
        const baseUrl = 'http://localhost:8765';
        const modal = document.getElementById('memberModal');
        const showFormBtn = document.getElementById('showFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const memberForm = document.getElementById('memberForm');
        const previewBox = document.getElementById('previewBox');
        const previewImg = document.getElementById('previewImg');
        const searchInput = document.getElementById('searchInput');

        // open/close modal
        function openModal() { modal.classList.remove('hidden'); }
        function closeModal() { modal.classList.add('hidden'); memberForm.reset(); previewBox.classList.add('hidden'); }

        showFormBtn.addEventListener('click', openModal);
        cancelBtn.addEventListener('click', closeModal);

        // image preview
        document.getElementById('memberImage').addEventListener('change', function () {
            if (this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImg.src = e.target.result;
                    previewBox.classList.remove('hidden');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // load members
        function loadMembers() {
            fetch(apiUrl + '.json')
                .then(r => r.json())
                .then(res => {
                    const members = res.data || [];
                    renderAll(members);
                    renderCurrent(members);
                    renderPermanent(members);
                    renderKaryakarini(members);

                    // search
                    searchInput.addEventListener('input', () => {
                        const term = searchInput.value.toLowerCase();
                        document.querySelectorAll('tbody tr').forEach(row => {
                            row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
                        });
                    });
                })
                .catch(err => console.error("❌ API load error", err));
        }

        function buildTable(members) {
            if (!members.length) return '<p class="text-gray-500">No data found.</p>';
            return `
        <div class="overflow-x-auto">
          <table class="w-full text-sm border">
            <thead class="bg-blue-100">
              <tr>
                <th class="px-3 py-2">Sr. No</th>
                <th class="px-3 py-2">Name</th>
                <th class="px-3 py-2">Designation</th>
                <th class="px-3 py-2">City</th>
                <th class="px-3 py-2">Valid Till</th>
                <th class="px-3 py-2">Permanent</th>
                <th class="px-3 py-2">Image</th>
                <th class="px-3 py-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              ${members.map((m, i) => `
                <tr class="hover:bg-gray-50">
                  <td class="px-3 py-2 border">${i + 1}</td>
                  <td class="px-3 py-2 border">${m.name}</td>
                  <td class="px-3 py-2 border">${m.designation || ''}</td>
                  <td class="px-3 py-2 border">${m.city || ''}</td>
                  <td class="px-3 py-2 border">${m.valid_till || ''}</td>
                  <td class="px-3 py-2 border">${m.is_permanent_member == 1 ? '<i class="fas fa-check text-green-600"></i>' : '<i class="fas fa-times text-red-600"></i>'}</td>
                  <td class="px-3 py-2 border">
                    ${m.image_url ? `<img src="${baseUrl + m.image_url}" class="w-12 h-12 object-cover rounded shadow">` : '—'}
                  </td>
                   <td class="px-4 py-2 border text-left space-x-2 border">
          <button onclick='editMember(${JSON.stringify(m)})'
    class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
    <i class="fa fa-edit"></i>
</button>

            <button  onclick="deleteMember(${m.id})"  class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
              <i class="fa fa-trash"></i>
            </button>
          </td>
                </tr>`).join('')}
            </tbody>
          </table>
        </div>`;
        }

        function renderAll(m) { document.getElementById('tab-all').innerHTML = buildTable(m); }
        function renderCurrent(m) { document.getElementById('tab-current').innerHTML = buildTable(m.filter(x => new Date(x.valid_till) >= new Date())); }
        function renderPermanent(m) { document.getElementById('tab-permanent').innerHTML = buildTable(m.filter(x => x.is_permanent_member == 1)); }
        function renderKaryakarini(m) {
            const groups = {};
            m.forEach(x => { if (!groups[x.karyakarini]) groups[x.karyakarini] = []; groups[x.karyakarini].push(x); });
            document.getElementById('tab-karyakarini').innerHTML = Object.entries(groups).map(([k, arr]) => `
          <div class="border rounded mb-2 shadow">
            <button class="w-full flex justify-between px-4 py-2 bg-gray-100 font-semibold toggle-collapse">
              Karyakarini #${k} <i class="fas fa-chevron-down"></i>
            </button>
            <div class="hidden p-2">${buildTable(arr)}</div>
          </div>`).join('');
            document.querySelectorAll('.toggle-collapse').forEach(btn => btn.addEventListener('click', () => btn.nextElementSibling.classList.toggle('hidden')));
        }

        // form submit (add/update)
        memberForm.addEventListener('submit', e => {
            e.preventDefault();
            const formData = new FormData(memberForm);
            const id = formData.get('id');
            let url = apiUrl + '.json';
            let method = 'POST';
            if (id) { url = apiUrl + '/' + id + '.json'; method = 'PUT'; }

            fetch(url, { method, body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        Swal.fire('❌ Error', 'Save failed.', 'error');
                    } else {
                        Swal.fire('✅ Success', id ? 'Member updated!' : 'Member added!', 'success');
                        closeModal();
                        loadMembers();
                    }
                })
                .catch(err => { console.error(err); Swal.fire('❌ Error', 'API error.', 'error'); });
        });

        // edit
        window.editMember = (m) => {
            openModal();
            document.getElementById('memberId').value = m.id;
            document.getElementById('memberName').value = m.name;
            document.getElementById('memberDesignation').value = m.designation || '';
            document.getElementById('memberCity').value = m.city || '';
            document.getElementById('memberValidTill').value = m.valid_till ? new Date(m.valid_till).toISOString().split('T')[0] : '';
            document.getElementById('memberPermanent').value = m.is_permanent_member;
            document.getElementById('memberKaryakarini').value = m.karyakarini || '';
            if (m.image_url) {
                previewImg.src = baseUrl + m.image_url;
                previewBox.classList.remove('hidden');
            }
        };

        // delete
        window.deleteMember = id => {
            Swal.fire({ title: 'Are you sure?', text: 'This will delete permanently.', icon: 'warning', showCancelButton: true })
                .then(res => {
                    if (res.isConfirmed) {
                        fetch(apiUrl + '/' + id + '.json', { method: 'DELETE' })
                            .then(r => r.json())
                            .then(() => { Swal.fire('Deleted!', 'Member removed.', 'success'); loadMembers(); })
                            .catch(err => Swal.fire('❌ Error', 'Delete failed', 'error'));
                    }
                });
        };

        // tab switching
        document.querySelectorAll('.tab-link').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();

                // remove active state from all tabs
                document.querySelectorAll('.tab-link').forEach(l => {
                    l.classList.remove('text-blue-600', 'border-blue-600');
                    l.classList.add('text-gray-500');
                    l.classList.remove('border-b-2');
                });

                // hide all tab content
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));

                // activate clicked tab
                link.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
                link.classList.remove('text-gray-500');

                const target = link.getAttribute('data-tab');
                document.getElementById('tab-' + target).classList.remove('hidden');
            });
        });


        loadMembers();
    });
</script>