<!-- add.php -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-3xl mx-auto mt-[100px] bg-white p-6 shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6 text-center">नया सदस्य जोड़ें</h1>

    <form id="addForm" enctype="multipart/form-data" class="space-y-4">

        <!-- Name -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">नाम*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-user"></i>
                </span>
                <input type="text" name="name" placeholder="नाम दर्ज करें" required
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
                <select name="designation" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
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
                    <option value="Sadasya">सदस्य</option>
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
                <input type="text" name="city" placeholder="शहर दर्ज करें" required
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
                <input type="date" name="valid_till"
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Permanent Member -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">स्थायी सदस्य*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa fa-user-check"></i>
                </span>
                <select name="is_permanent_member" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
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
                <input type="number" name="karyakarini" placeholder="कार्यकारिणी संख्या दर्ज करें" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Profile Image -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">प्रोफ़ाइल इमेज*</label>
            <input type="file" name="image" accept="image/*" required class="w-full border rounded px-3 py-2">
            <div id="previewBox" class="hidden mt-2 max-h-36 overflow-auto border p-1 rounded">
                <img id="previewImg" class="max-w-full h-auto rounded shadow">
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-2 mt-4">
            <a href="/admin/users/karyakarini" class="px-4 py-2 bg-gray-500 text-white rounded">रद्द करें</a>
            <button type="submit"
                style="position: relative; display: flex; align-items: center; gap: 8px; padding: 8px 16px; background-color: #2563eb; color: white; border-radius: 6px;">
                <span id="btnText">सहेजें</span>
                <i class="fa fa-spinner fa-spin" id="loadingIcon" style="display: none;"></i>
            </button>

        </div>
    </form>
</div>

<script>
    const form = document.getElementById('addForm');
    const loadingIcon = document.getElementById('loadingIcon');
    const previewBox = document.getElementById('previewBox');
    const previewImg = document.getElementById('previewImg');

    form.image.addEventListener('change', function () {
        if (this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { previewImg.src = e.target.result; previewBox.classList.remove('hidden'); };
            reader.readAsDataURL(this.files[0]);
        }
    });

    form.addEventListener('submit', e => {
        e.preventDefault();

        const btnText = document.getElementById('btnText');
        loadingIcon.style.display = 'inline-block'; // Show spinner
        btnText.style.display = 'none';             // Hide button text

        const formData = new FormData(form);
        fetch('/admin/karyakarini.json', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    Swal.fire('त्रुटि', 'सदस्य जोड़ने में विफल', 'error');
                } else {
                    Swal.fire('सफलता', 'सदस्य सफलतापूर्वक जोड़ा गया!', 'success')
                        .then(() => window.location.href = '/admin/users/karyakarini');
                }
            })
            .catch(() => Swal.fire('त्रुटि', 'कुछ गलत हो गया!', 'error'))
            .finally(() => {
                loadingIcon.style.display = 'none';   // Hide spinner
                btnText.style.display = 'inline';     // Show button text again
            });
    });

</script>