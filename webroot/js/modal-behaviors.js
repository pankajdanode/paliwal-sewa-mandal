window.ModalBehaviors = {

    /* GENERIC DEPENDENT DROPDOWN (GOTRA → UPJATI) */
    dependentSelect(e, el, root) {
        //alert('In dependentSelect fired'); return false;

        const targetSelector = el.dataset.target;
        const sourceSelector = el.dataset.source;

        if (!targetSelector || !sourceSelector) return;

        const target = root.querySelector(targetSelector);
        const sourceEl = root.querySelector(sourceSelector);

        if (!target || !sourceEl) return;

        let data = {};
        try {
            data = JSON.parse(sourceEl.dataset.source);
        } catch {
            return;
        }

        const value = el.value;

        target.innerHTML = '<option value=""> -- उपजाती चुनें* -- </option>';

        if (!data[value]) return;

        Object.entries(data[value]).forEach(([key, label]) => {
            const opt = document.createElement('option');
            opt.value = key;
            opt.textContent = label;
            target.appendChild(opt);
        });
    },
    
    relationChange(e, el, root) {
        //alert('relationChange fired'); //return false;
        const relation = el.value;
        const status = root.querySelector('#fm_marital_status');
        const name = root.querySelector('#fm_marital_full_name');
        const address = root.querySelector('#fm_marital_full_address');

        if (window.marital_titles?.[relation]) {
            name.placeholder = marital_titles[relation].title_1;
            address.placeholder = marital_titles[relation].title_2;
        }

        if (relation === 'पिता') {
            status.disabled = true;
            status.value = '';
        } else if (relation === 'पत्नी') {
            status.disabled = false;
            status.value = 'विवाहित';
        } else {
            status.disabled = false;
        }

        ModalBehaviors.toggleMarital(e, status, root);
    },

    toggleMarital(e, el, root) {
        //alert('toggleMarital fired'); //return false;
        const ifMarried = root.querySelector('#ifMarried');
        const late = root.querySelector('#latePatiPatniDiv');

        if (el.value === 'विवाहित') {
            ifMarried.style.display = 'block';
            late.style.display = 'none';
        }
        else if (el.value === 'अन्य(विधवा/विधुर)') {
            late.style.display = 'block';
            ifMarried.style.display = 'none';
        }
        else {
            ifMarried.style.display = 'none';
            late.style.display = 'none';
        }
    },

    copyAddress(e, el, root) {
        //alert('copyAddress fired'); //return false;
        const source = document.querySelector(el.dataset.source);
        const target = root.querySelector(el.dataset.target);

        if (!source || !target) return;

        target.value = el.checked ? source.value : '';
    },

    galleryUploader(e, el, root) {

        const fileInput = el;
        const preview = root.querySelector('#preview');
        const dropzone = root.querySelector('[data-dropzone]');

        if (!fileInput || !preview) return;

        let files = [];

        const MAX_FILES = 10;
        const MAX_SIZE_MB = 5;
        const COMPRESS_WIDTH = 1600;

        /* ---------- DRAG DROP ---------- */

        if (dropzone) {

            dropzone.addEventListener('dragover', e => {
                e.preventDefault();
                dropzone.classList.add('border-primary');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-primary');
            });

            dropzone.addEventListener('drop', e => {

                e.preventDefault();
                dropzone.classList.remove('border-primary');

                handleFiles(e.dataTransfer.files);
            });
        }

        /* ---------- FILE INPUT ---------- */

        fileInput.addEventListener('change', e => {
            handleFiles(e.target.files);
        });

        /* ---------- HANDLE FILES ---------- */

        async function handleFiles(selectedFiles){

            const MAX_SIZE = 300 * 1024; // 300 KB
            let errors = [];

            for (let file of selectedFiles){

                if(file.size > MAX_SIZE){
                    errors.push(`${file.name} must be less than 300 KB`);
                    continue;
                }

                if(files.length >= MAX_FILES){
                    errors.push(`Maximum ${MAX_FILES} images allowed`);
                    break;
                }

                if(file.size > MAX_SIZE_MB * 1024 * 1024){
                    errors.push(`${file.name} exceeds ${MAX_SIZE_MB}MB`);
                    continue;
                }

                const compressed = await compressImage(file);
                files.push(compressed);
            }

            /* SHOW SINGLE SWEET ALERT */
            if(errors.length){

                Swal.fire({
                    icon: 'warning',
                    title: 'Upload Warning',
                    html: `
                        <div style="text-align:left">
                            <ul style="margin:0;padding-left:18px">
                                ${errors.map(e => `<li>${e}</li>`).join('')}
                            </ul>
                        </div>
                    `,
                    confirmButtonText: 'OK'
                });

            }

            updateInputFiles();
            render();
        }

        /* ---------- COMPRESS IMAGE ---------- */

        function compressImage(file){

            return new Promise(resolve => {

                const img = new Image();
                const reader = new FileReader();

                reader.onload = e => {

                    img.src = e.target.result;

                    img.onload = () => {

                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        let width = img.width;
                        let height = img.height;

                        if(width > COMPRESS_WIDTH){
                            height = height * (COMPRESS_WIDTH / width);
                            width = COMPRESS_WIDTH;
                        }

                        canvas.width = width;
                        canvas.height = height;

                        ctx.drawImage(img,0,0,width,height);

                        canvas.toBlob(blob => {

                            const newFile = new File(
                                [blob],
                                file.name,
                                { type:'image/jpeg', lastModified:Date.now() }
                            );

                            resolve(newFile);

                        },'image/jpeg',0.75); // ~70% compression
                    };
                };

                reader.readAsDataURL(file);
            });
        }

        /* ---------- UPDATE INPUT ---------- */

        function updateInputFiles(){

            const dt = new DataTransfer();

            files.forEach(file => dt.items.add(file));

            fileInput.files = dt.files;
        }

        /* ---------- PREVIEW ---------- */

        function render(){

            preview.innerHTML = '';

            files.forEach((file,index)=>{

                const reader = new FileReader();

                reader.onload = e => {

                    const col = document.createElement('div');
                    col.className = 'col-md-3';
                    col.draggable = true;
                    col.dataset.index = index;

                    col.innerHTML = `
                    <div class="card shadow-sm">
                        <img src="${e.target.result}" 
                            class="img-fluid rounded-top"
                            style="height:140px;object-fit:cover">

                        <div class="p-2 text-center">

                            <button type="button"
                                class="btn btn-xs btn-danger remove-btn"
                                data-index="${index}">
                                <i class="bi bi-trash"></i>
                            </button>

                            <input type="radio"
                                name="markasmain"
                                value="${index}">
                        </div>
                    </div>
                    `;

                    preview.appendChild(col);
                };

                reader.readAsDataURL(file);
            });
        }

        /* ---------- REMOVE ---------- */

        preview.addEventListener('click', e => {

            const btn = e.target.closest('.remove-btn');
            if(!btn) return;

            const index = btn.dataset.index;

            files.splice(index,1);

            updateInputFiles();
            render();
        });

        /* ---------- DRAG SORT ---------- */

        let dragIndex = null;

        preview.addEventListener('dragstart', e=>{
            dragIndex = e.target.dataset.index;
        });

        preview.addEventListener('dragover', e=>{
            e.preventDefault();
        });

        preview.addEventListener('drop', e=>{

            e.preventDefault();

            const targetIndex = e.target.closest('[data-index]')?.dataset.index;

            if(targetIndex === undefined) return;

            const moved = files.splice(dragIndex,1)[0];

            files.splice(targetIndex,0,moved);

            updateInputFiles();
            render();
        });

    },

    ajaxAction(e, el, root) {

        e.preventDefault();

        const url = el.dataset.url;
        const method = el.dataset.method || 'POST';
        const confirmMsg = el.dataset.confirm || 'Are you sure?';
        const successMsg = el.dataset.success || 'Action completed';
        const reload = el.dataset.reload || 'false';

        if (!url) return;

        Swal.fire({
            title: 'Are you sure?',
            text: confirmMsg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {

            if (!result.isConfirmed) return;

            fetch(url, {
                method: method,
                headers: {
                    "X-CSRF-Token": document.querySelector('meta[name="csrfToken"]').content,
                    "Content-Type": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {

                if (data.status === "success") {

                    Swal.fire("Success", data.message || successMsg, "success");

                    /* remove element if needed */
                    if (el.dataset.remove) {
                        const target = root.querySelector(el.dataset.remove);
                        if (target) target.remove();
                    }

                    /* reload if needed */
                    if (reload === "true") {
                        location.reload();
                    }

                } else {
                    Swal.fire("Error", data.message || "Something went wrong", "error");
                }

            })
            .catch(() => {
                Swal.fire("Error", "Server error", "error");
            });

        });

    },


};
