

     
  (() => {
    'use strict';

    let storedFiles = [];
    const fileInput = document.getElementById('files');
    const preview = document.getElementById('preview');

    const MAX_SIZE = 300 * 1024; // 100 KB

    fileInput.addEventListener('change', function () {

      let newFiles = Array.from(this.files);

      

    // ===== FILE SIZE VALIDATION START =====
    const invalidFiles = newFiles.filter(function(file) {
        return file.size > MAX_SIZE;
    });

    if (invalidFiles.length > 0) {

        /* let names = invalidFiles.map(function(f) {
            return f.name;
        }).join("\n");
        alert("These files exceed 300 KB limit:\n" + names); */

        const names = invalidFiles.map(f => f.name).join("<br>");

        Swal.fire({
            title: 'फ़ाइल साइज अधिक है',
            html: `<strong>ये फ़ाइलें 300 KB से बड़ी हैं:</strong><br>${names}`,
            icon: 'warning',
            confirmButtonText: 'ठीक है',
            customClass: {
                confirmButton: 'btn btn-danger'
            },
            buttonsStyling: false
        });


        

        this.value = "";                 // clear input
        fileInput.classList.add('is-invalid');
        return;                          // STOP further execution
    }

    fileInput.classList.remove('is-invalid');
    // ===== FILE SIZE VALIDATION END =====

        storedFiles = [...storedFiles, ...Array.from(this.files)];

        // Remove duplicates
        storedFiles = storedFiles.filter(
            (file, index, self) =>
                index === self.findIndex(f => f.name === file.name && f.size === file.size)
        );

        updateInputFiles();
        renderPreviews();
    });

    function updateInputFiles() {
        const dt = new DataTransfer();
        storedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function renderPreviews() {
        preview.innerHTML = '';

        storedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = e => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3';

                col.innerHTML = `
                    <div class="card shadow-sm">
                        <img src="${e.target.result}" class="card-img-top img-thumbnail"
                            style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 text-center">
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger remove-btn"
                                    data-index="${index}">
                                Remove
                            </a> 
                            
                        </div>
                    </div>
                `;

                preview.appendChild(col);

                col.querySelector('.remove-btn').addEventListener('click', () => {
                    removeFile(index);
                });
            };

            reader.readAsDataURL(file);
        });
    }

    function removeFile(index) {
        storedFiles.splice(index, 1);
        updateInputFiles();
        renderPreviews();
    }



  })();
  