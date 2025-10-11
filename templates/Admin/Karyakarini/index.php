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
                    class="tab-link inline-block p-4 text-blue-600 border-b-2 border-blue-600">सभी सदस्य</a></li>
            <li><a href="#" data-tab="current"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">वर्तमान कार्यकारिणी</a></li>
            <li><a href="#" data-tab="karyakarini"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">कार्यकारिणी</a></li>
            <li><a href="#" data-tab="permanent"
                    class="tab-link inline-block p-4 text-gray-500 hover:text-blue-600">स्थायी सदस्य</a></li>
        </ul>
    </div>

    <!-- Header -->
    <div class="flex justify-between items-center">

        <!-- Search -->
        <div class="mb-4 w-full max-w-sm">
            <input id="searchInput" type="text" placeholder="सदस्यों को खोजें..."
                class="w-full px-4 py-2 border rounded shadow-sm focus:ring focus:ring-blue-300">
        </div>

        <!-- Add button -->
        <button id="showFormBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            <i class="fas fa-user-plus"></i> नया सदस्य जोड़ें
        </button>
    </div>

    <!-- Tables -->
    <div id="tab-all" class="tab-content"></div>
    <div id="tab-current" class="tab-content hidden"></div>
    <div id="tab-karyakarini" class="tab-content hidden"></div>
    <div id="tab-permanent" class="tab-content hidden"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = 'http://localhost:8765/admin/karyakarini';
    const baseUrl = 'http://localhost:8765';
    const searchInput = document.getElementById('searchInput');

    // redirect to Add page
    document.getElementById('showFormBtn').addEventListener('click', () => {
        window.location.href = '/admin/users/karyakarini/add';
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
        if (!members.length) return '<p class="text-gray-500">कोई डेटा नहीं मिला।</p>';
        return `
        <div class="overflow-x-auto">
          <table class="w-full text-sm border">
            <thead class="bg-blue-100">
              <tr>
                <th class="px-3 py-2">क्रमांक</th>
                <th class="px-3 py-2">नाम</th>
                <th class="px-3 py-2">पद</th>
                <th class="px-3 py-2">शहर</th>
                <th class="px-3 py-2">मान्य तिथि</th>
                <th class="px-3 py-2">स्थायी</th>
                <th class="px-3 py-2">छवि</th>
                <th class="px-3 py-2">क्रियाएँ</th>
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
                  <td class="px-4 py-2 border text-left space-x-2">
                    <button onclick="editReport(${m.id})"
                        class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button onclick="deleteMember(${m.id})"
                        class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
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
              कार्यकारिणी #${k} <i class="fas fa-chevron-down"></i>
            </button>
            <div class="hidden p-2">${buildTable(arr)}</div>
          </div>`).join('');
        document.querySelectorAll('.toggle-collapse').forEach(btn => btn.addEventListener('click', () => btn.nextElementSibling.classList.toggle('hidden')));
    }

    // redirect to Edit page
    window.editReport = function(id) {
        localStorage.setItem('id', id);
        window.location.href = '/admin/users/karyakarini/edit';
    };

    // delete
    window.deleteMember = id => {
        Swal.fire({
            title: 'क्या आप सुनिश्चित हैं?',
            text: 'यह स्थायी रूप से हट जाएगा।',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'हाँ, हटाएँ',
            cancelButtonText: 'रद्द करें'
        }).then(res => {
            if (res.isConfirmed) {
                fetch(apiUrl + '/' + id + '.json', { method: 'DELETE' })
                    .then(r => r.json())
                    .then(() => { Swal.fire('हटा दिया गया!', 'सदस्य हटा दिया गया।', 'success'); loadMembers(); })
                    .catch(err => Swal.fire('❌ त्रुटि', 'हटाना विफल हुआ।', 'error'));
            }
        });
    };

    // tab switching
    document.querySelectorAll('.tab-link').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('.tab-link').forEach(l => {
                l.classList.remove('text-blue-600', 'border-blue-600');
                l.classList.add('text-gray-500');
                l.classList.remove('border-b-2');
            });
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            link.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
            link.classList.remove('text-gray-500');
            const target = link.getAttribute('data-tab');
            document.getElementById('tab-' + target).classList.remove('hidden');
        });
    });

    loadMembers();
});
</script>
