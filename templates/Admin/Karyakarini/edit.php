<!-- edit.php -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-3xl mx-auto mt-[100px] bg-white p-6 shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6 text-center">सदस्य संपादित करें</h1>

    <form id="editForm" enctype="multipart/form-data" class="space-y-4">

        <input type="hidden" name="id" id="memberId">

        <!-- Name -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">नाम*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-user"></i>
                </span>
                <input type="text" name="name" id="memberName" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Designation -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">पद*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-briefcase"></i>
                </span>
                <select name="designation" id="memberDesignation" required
                    class="w-full px-3 py-2 outline-none text-gray-700">
                    <option value="">-- चयन करें --</option>
                    <option value="अध्यक्ष">अध्यक्ष</option>
                    <option value="उपाधयक्ष">उपाधयक्ष</option>
                    <option value="उपाधयक्ष(महिला)">उपाधयक्ष(महिला)</option>
                    <option value="कोषाध्यक्ष">कोषाध्यक्ष</option>
                    <option value="मंत्री(सचिव)">मंत्री(सचिव)</option>
                    <option value="सह-कोषाध्यक्ष">सह-कोषाध्यक्ष</option>
                    <option value="उपमंत्री">उपमंत्री</option>
                    <option value="छात्रमंत्री">छात्रमंत्री</option>
                    <option value="निर्देशक">निर्देशक</option>
                    <option value="सदस्य">सदस्य</option>
                </select>
            </div>
        </div>

        <!-- City -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">शहर*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-city"></i>
                </span>
                <input type="text" name="city" id="memberCity" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Valid Till -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">वैधता समाप्ति</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-calendar-days"></i>
                </span>
                <input type="date" name="valid_till" id="memberValidTill"
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Permanent Member -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">स्थायी सदस्य*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-check-circle"></i>
                </span>
                <select name="is_permanent_member" id="memberPermanent" required
                    class="w-full px-3 py-2 outline-none text-gray-700">
                    <option value="0">नहीं</option>
                    <option value="1">हाँ</option>
                </select>
            </div>
        </div>

        <!-- Karyakarini -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">कार्यकारिणी*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-users"></i>
                </span>
                <input type="number" name="karyakarini" id="memberKaryakarini" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Profile Image -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">प्रोफ़ाइल इमेज</label>
            <input type="file" name="image" id="memberImage" accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <div id="previewBox" class="mt-2 hidden max-h-36 overflow-auto border p-1 rounded">
                <img id="previewImg" class="max-w-full h-auto rounded shadow">
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-2 mt-4">
            <button type="button" id="cancelBtn" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">रद्द
                करें</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">सहेजें</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const apiUrl = 'http://localhost:8765/admin/karyakarini';
        const baseUrl = 'http://localhost:8765';
        const memberId = localStorage.getItem('id');

        const memberForm = document.getElementById('editForm');
        const previewBox = document.getElementById('previewBox');
        const previewImg = document.getElementById('previewImg');
        const cancelBtn = document.getElementById('cancelBtn');

        if (!memberId) {
            Swal.fire('❌ त्रुटि', 'कोई सदस्य ID नहीं मिली।', 'error');
            return;
        }

        // ✅ Fetch member data by ID
        fetch(`${apiUrl}/${memberId}.json`)
            .then(res => res.json())
            .then(data => {
                const m = data.member; // ✅ Correct key here

                if (!m) {
                    Swal.fire('❌ त्रुटि', 'सदस्य डेटा नहीं मिला।', 'error');
                    return;
                }
                // ✅ Fill form fields
                document.getElementById('memberId').value = m.id;
                document.getElementById('memberName').value = m.name || '';
                document.getElementById('memberDesignation').value = m.designation || '';
                document.getElementById('memberCity').value = m.city || '';
                document.getElementById('memberValidTill').value = m.valid_till
                    ? new Date(m.valid_till).toISOString().split('T')[0]
                    : '';
                document.getElementById('memberPermanent').value = m.is_permanent_member ?? '0';
                document.getElementById('memberKaryakarini').value = m.karyakarini || '';

                // ✅ Show existing profile image
                if (m.image_url) {
                    previewImg.src = baseUrl + m.image_url;
                    previewBox.classList.remove('hidden');
                }
            })
            .catch(() => Swal.fire('❌ त्रुटि', 'सदस्य डेटा लोड करने में त्रुटि हुई।', 'error'));

        // ✅ Image preview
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

        // ✅ Cancel button
        cancelBtn.addEventListener('click', () => window.history.back());

        // ✅ Submit form to update member
        memberForm.addEventListener('submit', e => {
            e.preventDefault();
            const formData = new FormData(memberForm);

            fetch(`${apiUrl}/${memberId}.json`, {
                method: 'PUT',
                body: formData
            })
                .then(r => r.json())
                .then(data => {
                    if (data.message && data.message.includes('Updated successfully')) {
                        Swal.fire('✅ सफलता', 'सदस्य अपडेट किया गया।', 'success').then(() => {
                            window.location.href = '/admin/users/karyakarini';
                        });
                    } else {
                        Swal.fire('❌ त्रुटि', 'सदस्य अपडेट विफल।', 'error');
                    }
                })
                .catch(() => Swal.fire('❌ त्रुटि', 'API त्रुटि।', 'error'));
        });
    });
</script>