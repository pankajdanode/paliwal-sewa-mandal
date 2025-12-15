<!-- add.php -->
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- Page Title -->
<div class="page-title">
  <nav class="breadcrumbs">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <ol class="mb-0">
            <li>
              <?= htmlspecialchars_decode(
                  $this->Html->link(
                      '<i class="tm-icon zmdi zmdi-home"></i> Home',
                      '/',
                      ['title'=>'Home']
                  )
              ); ?>
            </li>
            <li class="current"><b>Members List - Parichay Patras</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?= htmlspecialchars_decode(
              $this->Html->link(
                  '<i class="bi bi-plus"></i> Add',
                  'parichay-online-registration',
                  ['class' => 'btn btn-lg btn-primary', 'target'=>'_blank']
              )
          ); ?>
        </div>
      </div>
    </div>
  </nav>
</div>
<!-- End Page Title -->
 
<div class="max-w-xl mx-auto mt-[150px] bg-white shadow-lg p-6 rounded-lg">
    <h1 class="text-2xl font-bold mb-6 text-left">समाचार जोड़ें</h1>

    <form id="addForm" enctype="multipart/form-data">
        <label class="block text-gray-700 font-medium mb-2">शीर्षक*</label>
        <div
            class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-300 mb-4">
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
            <button type="submit" id="saveBtn"
                style="display: flex; align-items: center; gap: 6px; padding: 8px 16px; background-color: #2563eb; color: white; border-radius: 6px; cursor: pointer;">
                <span id="btnText">सहेजें</span>
                <i class="fa-solid fa-spinner fa-spin" id="btnLoader" style="display: none;"></i>
            </button>

        </div>
    </form>
</div>

<script>
    document.getElementById("addForm").addEventListener("submit", function (e) {
        e.preventDefault();

        const saveBtn = document.getElementById("saveBtn");
        const btnText = document.getElementById("btnText");
        const btnLoader = document.getElementById("btnLoader");

        // Show loader, hide text, disable button
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        saveBtn.style.pointerEvents = 'none';
        saveBtn.style.opacity = '0.7';

        const formData = new FormData(this);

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
                // Hide loader, show text, enable button
                btnText.style.display = 'inline';
                btnLoader.style.display = 'none';
                saveBtn.style.pointerEvents = 'auto';
                saveBtn.style.opacity = '1';
            });
    });

</script>