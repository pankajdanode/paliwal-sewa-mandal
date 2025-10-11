<!-- edit.php -->
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-xl mx-auto mt-[100px] bg-white shadow-lg p-6 rounded-lg" style="margin-top: 150px;">
    <h1 class="text-2xl font-bold mb-6 text-center">समाचार संपादित करें</h1>

    <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" id="recordId" name="id">

        <label class="block text-gray-700 font-medium mb-2">शीर्षक*</label>
        <div
            class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300 mb-4">
            <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                <i class="fa-solid fa-heading"></i>
            </span>
            <input type="text" name="title" id="title" required
                class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
        </div>

        <label class="block text-gray-700 font-medium mb-2">इमेज अपलोड करें</label>
        <input type="file" name="file" id="file" accept="image/*" class="w-full px-3 py-2 border rounded mb-4">

        <div class="flex justify-end gap-2">
            <a href="/admin/users/news" class="px-4 py-2 bg-gray-500 text-white rounded">रद्द करें</a>
            <button type="submit" id="updateBtn"
                class="px-4 py-2 bg-blue-600 text-white rounded flex items-center gap-2">
                <span id="btnText">अपडेट करें</span>
                <i class="fa fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
            </button>

        </div>
    </form>
</div>

<script>
    const id = localStorage.getItem('id'); // Get id from localStorage

    // Fetch existing record
    fetch(`/admin/news/view/${id}.json`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('recordId').value = data.news.id;
            document.getElementById('title').value = data.news.title;
        })
        .catch(err => console.error("Error fetching record:", err));

    // Submit updated data
    document.getElementById('editForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const updateBtn = document.getElementById("updateBtn");
        const btnText = document.getElementById("btnText");
        const btnLoader = document.getElementById("btnLoader");

        // Show spinner, hide text, disable button
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        updateBtn.style.pointerEvents = 'none';
        updateBtn.style.opacity = '0.7';

        const formData = new FormData(this);

        fetch(`/admin/news/edit/${id}.json`, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(res => {
                Swal.fire("सफलता", res.message, "success").then(() => {
                    window.location.href = "/admin/users/news";
                });
            })
            .catch(err => {
                Swal.fire("त्रुटि", "कुछ गलत हो गया!", "error");
                console.error(err);
            })
            .finally(() => {
                // Hide spinner, show text, enable button
                btnText.style.display = 'inline';
                btnLoader.style.display = 'none';
                updateBtn.style.pointerEvents = 'auto';
                updateBtn.style.opacity = '1';
            });
    });

</script>