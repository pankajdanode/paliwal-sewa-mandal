<!-- add.php -->
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-xl mx-auto mt-[150px] bg-white shadow-lg p-6 rounded-lg">
    <h1 class="text-2xl font-bold mb-6 text-left">समाचार जोड़ें</h1>

    <form id="addForm" enctype="multipart/form-data">
        <label class="block text-gray-700 font-medium mb-2">शीर्षक*</label>
        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300 mb-4">
            <span class="px-3 py-2 text-blue-500 border-r border-gray-300 bg-gray-50">
                <i class="fa-solid fa-heading"></i>
            </span>
            <input type="text" name="title" placeholder="शीर्षक लिखें" required
                class="w-full px-3 py-2 outline-none text-gray-700 placeholder-gray-400">
        </div>

        <label class="block text-gray-700 font-medium mb-2">इमेज अपलोड करें*</label>
        <input type="file" name="file" accept="image/*" required class="w-full px-3 py-2 border rounded mb-4">

        <div class="flex justify-end gap-2">
            <a href="/admin/users/news" class="px-4 py-2 bg-gray-500 text-white rounded">रद्द करें</a>
            <button type="submit" id="saveBtn" class="px-4 py-2 bg-blue-600 text-white rounded flex items-center gap-2">
                <span>सहेजें</span>
                <!-- <i class="fa fa-spinner fa-spin hidden" id="loadingIcon"></i> -->
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById("addForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const saveBtn = document.getElementById("saveBtn");
    // const loadingIcon = document.getElementById("loadingIcon");

    // Show loading spinner
    // loadingIcon.classList.remove("hidden");
    // saveBtn.disabled = true;

    let formData = new FormData(this);

    fetch("/admin/news/add.json", { method: "POST", body: formData })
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
            // Hide spinner and enable button
            // loadingIcon.classList.add("hidden");
            // saveBtn.disabled = false;
        });
});
</script>
