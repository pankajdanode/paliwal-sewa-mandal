const AjaxFormManager = {

  modalEl: document.getElementById('ajaxModal'),
  modalBody: document.getElementById('ajaxModalBody'),
  modalTitle: document.getElementById('ajaxModalTitle'),
  validator: null,

  async openModal(btn) {
    this.modalTitle.textContent = btn.dataset.title || 'Form';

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

    this.modalBody.innerHTML = await res.text();

    // 🔥 load validation dynamically
    await this.loadValidation(btn.dataset.validation);

    this.initForm();
  },

  async loadValidation(name) {
    if (!name) return;

    // Prevent duplicate loading
    if (window.FormValidators?.[name]) return;

    await import(`/js/validations/${name}.js`);
  },

  initForm() {
    const form = this.modalBody.querySelector('form');
    if (!form) return;

    if (this.validator) this.validator.destroy();

    const key = form.dataset.validation;
    const rules = window.FormValidators?.[key];
    if (!rules) return;

    this.validator = new JustValidate('#' + form.id, {
      errorFieldCssClass: 'is-invalid',
      successFieldCssClass: 'is-valid',
      errorLabelCssClass: 'text-danger'
    });

    rules(this.validator);

    this.validator.onSuccess(() => {
      this.submitForm(form);
    });
  },

  async submitForm(form) {
    const formData = new FormData(form);

    const res = await fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });

    if (res.headers.get('content-type')?.includes('application/json')) {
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
    } else {
      this.modalBody.innerHTML = await res.text();
      this.initForm(); // 🔁 re-bind after errors
    }
  }
};

// Global click handler
document.addEventListener('click', (e) => {
  const btn = e.target.closest('.ajax-modal');
  if (!btn) return;
  AjaxFormManager.openModal(btn);
});


function initGotraUpjati() {

    alert('initGotraUpjati'); //return false;

    const gotraSelect = document.getElementById('Gotra');
    const upjatiSelect = document.getElementById('upjati');
    const dataEl = document.getElementById('upjati-data'); alert(dataEl);

    if (!gotraSelect || !upjatiSelect || !dataEl) return;

    const upjatis = JSON.parse(dataEl.dataset.upjatis);

    gotraSelect.addEventListener('change', function () {
        const gotraId = this.value;

        // Clear options
        upjatiSelect.innerHTML =
            '<option value=""> -- उपजाती चुनें* -- </option>';

        if (upjatis[gotraId]) {
            Object.keys(upjatis[gotraId]).forEach(key => {
                const option = document.createElement('option');
                option.value = key;
                option.textContent = upjatis[gotraId][key];
                upjatiSelect.appendChild(option);
            });
        }
    });
}


function confirmdelete(userID) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'Delete this member? This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `/admin/users/delete/`+userID;
      //const form = document.getElementById('delete-form-' + userID);
      //if (form) form.submit();
    }
  });
}
