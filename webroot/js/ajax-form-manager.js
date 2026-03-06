const AjaxModal = {

    modalEl: document.getElementById('ajaxModal'),
    modalBody: document.getElementById('ajaxModalBody'),
    modalTitle: document.getElementById('ajaxModalTitle'),
    modal: null,
    validator: null,

    /*  close Existing Modal if open model on model  */

    closeExistingModal() {

        const opened = document.querySelector('.modal.show');
        if (!opened) return;

        const instance = bootstrap.Modal.getInstance(opened);
        if (instance) instance.hide();

        // remove stuck backdrop
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

        document.body.classList.remove('modal-open');
        document.body.style = '';
    },

    /*  OPEN MODAL  */

    async openModal(btn) {

        this.closeExistingModal(); // <-- ADD THIS LINE FIRST

        this.modalTitle.textContent = btn.dataset.title || 'Details';

        this.modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border"></div>
            </div>
        `;

        this.modal = new bootstrap.Modal(this.modalEl);
        this.modal.show();

        const res = await fetch(btn.dataset.url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const html = await res.text();
        this.modalBody.innerHTML = html;

        await this.loadValidation(btn.dataset.validation);

        /* Wait modal animation finish */
        this.modalEl.addEventListener('shown.bs.modal', () => {
            this.afterLoad(btn);
        }, { once: true });
    },

    /*  AFTER CONTENT LOAD (ROUTER) */
    //afterLoad(btn) {
    afterLoad(btn = {}) {

        // Always enable tooltip
        this.initTooltips(this.modalBody);

        /* AUTO BEHAVIOR ENGINE */
        this.autoInit(this.modalBody);

        // VIEW ONLY (no form)
        //if (btn.dataset.view !== undefined) return;
        if (btn?.dataset?.view !== undefined) return;

        // FORM MODE
        const form = this.modalBody.querySelector('form');
        if (!form) return;

        this.initForm(form);
    },

    /*  LOAD VALIDATION FILE (DYNAMIC IMPORT)  */

    async loadValidation(name) {
        if (!name) return;
        if (window.FormValidators?.[name]) return;

        await import(`/js/validations/${name}.js`);
    },

    /*  FORM INITIALIZATION */

    initForm(form) {

        //this.bindUpjatis(form);
        this.initTooltips(form);

        if (this.validator) {
            this.validator.destroy();
            this.validator = null;
        }

        const key = form.dataset.validation;
        const rules = window.FormValidators?.[key];
        if (!rules) return;

        this.validator = new JustValidate('#' + form.id, {
            errorFieldCssClass: 'is-invalid',
            successFieldCssClass: 'is-valid',
            errorLabelCssClass: 'text-danger'
        });

        rules(this.validator);

        this.validator.onSuccess(() => this.submitForm(form));
    },


    /* TOOLTIP FIX FOR MODAL */
    initTooltips(parent = document) {

        const tooltipEls = parent.querySelectorAll('[data-bs-toggle="tooltip"]');

        tooltipEls.forEach(el => {

            const existing = bootstrap.Tooltip.getInstance(el);
            if (existing) existing.dispose();

            new bootstrap.Tooltip(el, {
                container: this.modalEl,
                boundary: 'window',
                trigger: 'hover focus',
                html: true
            });
        });
    },

    /* SUBMIT FORM (AJAX) */
    async submitForm(form) {

        const submitBtn = form.querySelector('[type="submit"]');

        let originalText = '';

        if (submitBtn) {
            originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2"></span>
                Processing...
            `;
        }
    
        const formData = new FormData(form);

        const res = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const contentType = res.headers.get('content-type') || '';

        /* SUCCESS JSON RESPONSE */
        if (contentType.includes('application/json')) {

            const data = await res.json();

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    this.modal.hide();
                    location.reload();
                });
            }
            return;
        }

        /* VALIDATION ERROR → RETURN HTML FORM AGAIN */
        this.modalBody.innerHTML = await res.text();

        // Reinitialize again after server validation errors
        //this.afterLoad({});
        this.afterLoad();

    },

    autoInit(container) {

        /* INIT HANDLERS (RUN ON LOAD) */
        container.querySelectorAll('[data-init]').forEach(el => {
            const fn = el.dataset.init;
            if (window.ModalBehaviors?.[fn]) {
                window.ModalBehaviors[fn](null, el, container);
            }
        });
    
        /* CHANGE HANDLERS */
        container.querySelectorAll('[data-change]').forEach(el => {
            const fn = el.dataset.change;
            if (window.ModalBehaviors?.[fn]) {
                el.addEventListener('change', e =>
                    window.ModalBehaviors[fn](e, el, container)
                );
            }
        });

        /* CLICK HANDLERS */
        container.querySelectorAll('[data-click]').forEach(el => {
            const fn = el.dataset.click;
            if (window.ModalBehaviors?.[fn]) {
                el.addEventListener('click', e =>
                    window.ModalBehaviors[fn](e, el, container)
                );
            }
        });

        /* INPUT HANDLERS */
        container.querySelectorAll('[data-input]').forEach(el => {
            const fn = el.dataset.input;
            if (window.ModalBehaviors?.[fn]) {
                el.addEventListener('input', e =>
                    window.ModalBehaviors[fn](e, el, container)
                );
            }
        });
    }

};


/*  GLOBAL AUTO BIND (NO onclick NEEDED) */

document.addEventListener('click', (e) => {

    const btn = e.target.closest('[data-url].ajax-modal');
    if (!btn) return;

    e.preventDefault();
    AjaxModal.openModal(btn);
});

document.addEventListener('hidden.bs.modal', () => {
    if (!document.querySelector('.modal.show')) {
        document.body.classList.remove('modal-open');
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    }
});



/* GLOBAL DELETE HANDLER  */

const AjaxDelete = {

    async confirmAndDelete(btn) {

        const url = btn.dataset.url;
        if (!url) return;

        const result = await Swal.fire({
            title: btn.dataset.title || 'Are you sure?',
            text: btn.dataset.text || "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: btn.dataset.confirmbuttontext || 'Yes, delete it!',
            cancelButtonText: btn.dataset.cancelbuttontext || 'Cancel'
            //confirmButtonText: 'Yes, delete it!',
            //cancelButtonText: 'Cancel'
        });

        if (!result.isConfirmed) return;

        // loading state
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {

            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await res.json();

            if (data.status === 'success') {

                await Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: data.message || 'Record deleted successfully',
                    timer: 1200,
                    showConfirmButton: false
                });

                this.removeRow(btn);

            } else {
                throw new Error(data.message || 'Delete failed');
            }

        } catch (e) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: e.message || 'Something went wrong'
            });

            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash"></i>';
        }
    },

    /* Remove table row automatically */
    removeRow(btn) {

        const row = btn.closest('tr');
        if (!row) {
            location.reload();
            return;
        }

        row.style.transition = 'all .25s ease';
        row.style.opacity = '0';
        row.style.transform = 'translateX(40px)';

        setTimeout(() => row.remove(), 250);
    }
};


/* AUTO BIND DELETE BUTTONS */
document.addEventListener('click', function(e){

    const btn = e.target.closest('.ajax-delete');
    if (!btn) return;

    e.preventDefault();
    AjaxDelete.confirmAndDelete(btn);
});

