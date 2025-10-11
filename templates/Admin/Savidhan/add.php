<!-- Tailwind + SweetAlert -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="max-w-xl mx-auto mt-[100px] bg-white shadow-lg p-6 rounded-lg" style="margin-top:150px;">
    <h1 class="text-2xl font-bold mb-6 text-center">सविधान जोड़ें</h1>

    <form id="addForm" enctype="multipart/form-data">
        <!-- Title -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">शीर्षक*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa-solid fa-heading"></i>
                </span>
                <input type="text" name="title" id="title" placeholder="शीर्षक लिखें" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Subtitle -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">उपशीर्षक</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa-solid fa-subscript"></i>
                </span>
                <input type="text" name="subtitle" id="subtitle" placeholder="उपशीर्षक लिखें"
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Upload PDF -->
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-1">PDF अपलोड करें*</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa-solid fa-file-pdf"></i>
                </span>
                <input type="file" name="file" id="file" accept=".pdf" required
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
        </div>

        <!-- Buttons -->
        <!-- Buttons -->
        <div class="flex justify-end gap-2">
            <a href="/admin/users/savidhan" class="px-4 py-2 bg-gray-500 text-white rounded">रद्द करें</a>
            <button type="submit" id="saveBtn"
                style="position: relative; display: flex; align-items: center; gap: 6px; padding: 8px 16px; background-color: #2563eb; color: white; border-radius: 6px; cursor: pointer;">
                <span id="btnText">सहेजें</span>
                <i class="fa-solid fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
            </button>
        </div>

    </form>
</div>

<script>
    document.getElementById("addForm").addEventListener("submit", function (e) {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        const btnText = document.getElementById('btnText');
        const btnLoader = document.getElementById('btnLoader');

        // Show loader, hide text, disable button
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        saveBtn.style.pointerEvents = 'none';
        saveBtn.style.opacity = '0.7';

        let formData = new FormData(this);

        fetch("/admin/savidhan/add.json", { method: "POST", body: formData })
            .then(res => res.json())
            .then(res => {
                Swal.fire("सफलता",'सफलतापूर्वक बचाया', "success").then(() => {
                    window.location.href = "/admin/users/savidhan";
                });
            })
            .catch(err => {
                Swal.fire("त्रुटि", "कुछ गलत हो गया!", "error");
                console.error(err);
            })
            .finally(() => {
                // Hide loader, show text, enable button
                btnText.style.display = 'inline';
                btnLoader.style.display = 'none';
                saveBtn.style.pointerEvents = 'auto';
                saveBtn.style.opacity = '1';
            });
    });

</script>