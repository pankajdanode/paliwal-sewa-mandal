<!-- Tailwind + SweetAlert + Font Awesome -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="max-w-xl mx-auto mt-[100px] bg-white shadow-lg p-6 rounded-lg" style="margin-top:150px;">
    <h1 class="text-2xl font-bold mb-6 text-left">सविधान संपादित करें</h1>

    <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" name="id" id="recordId">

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

        <!-- File Upload -->
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-1">PDF अपलोड करें</label>
            <div
                class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300">
                <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                    <i class="fa-solid fa-file-pdf"></i>
                </span>
                <input type="file" name="file" id="file" accept=".pdf"
                    class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
            </div>
            <p id="currentFile" class="mt-2 text-sm text-blue-600 hidden"></p>
        </div>

        <!-- Buttons -->
        <button type="submit" id="saveBtn"
            style="position: relative; display: flex; align-items: center; gap: 6px; padding: 8px 16px; background-color: #2563eb; color: white; border-radius: 6px; cursor: pointer;">
            <span id="btnText">सहेजें</span>
            <i class="fa-solid fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
        </button>

    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const id = localStorage.getItem("id");
        if (!id) {
            Swal.fire("त्रुटि", "संपादित करने के लिए ID नहीं मिली!", "error").then(() => {
                window.location.href = "/admin/savidhan";
            });
            return;
        }

        document.getElementById("recordId").value = id;

        // Fetch existing data
        fetch(`/admin/savidhan/view/${id}.json`)
            .then(res => res.json())
            .then(res => {
                const data = res.savidhan;
                document.getElementById("title").value = data.title || '';
                document.getElementById("subtitle").value = data.subtitle || '';
                if (data.file_url) {
                    const currentFile = document.getElementById("currentFile");
                    currentFile.innerHTML = `वर्तमान फ़ाइल: <a href="${data.file_url}" target="_blank" class="underline">View PDF</a>`;
                    currentFile.classList.remove("hidden");
                }
            })
            .catch(err => console.error(err));

        // Submit update
        document.getElementById("editForm").addEventListener("submit", function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            const saveBtn = document.getElementById('saveBtn');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');

            // Show loader, hide text, disable button
            btnText.style.display = 'none';
            btnLoader.style.display = 'inline-block';
            saveBtn.style.pointerEvents = 'none';
            saveBtn.style.opacity = '0.7';

            fetch(`/admin/savidhan/edit/${id}.json`, { method: "POST", body: formData })
                .then(res => res.json())
                .then(res => {
                    Swal.fire("सफलता", 'सफलतापूर्वक अपडेट किया गया', "success").then(() => {
                        localStorage.removeItem("id");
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

    });
</script>