<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;

$add = $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Member', 'escape' => false]);

$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;

?>

<div id="upjati-data" data-upjatis='<?= h(json_encode($upjatisHindi)) ?>'> </div>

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
            <li class="current"><b>Parichay Patra List</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          <?php 
          echo $this->Html->link('<i class="bi bi-plus"></i> Add New', ['controller' => 'FamilyHeads', 'action' => 'add'],['class' => 'btn btn-sm btn-primary ajax-popup', 'data-glightbox' => 'type: ajax,width:700px','escape' => false]);
          //echo $this->Html->link('<i class="bi bi-plus"></i> Add New', 'javascript:void(0)',['class' => 'btn btn-sm btn-primary ajax-modal', 'data-url' => $this->Url->build(['action' => 'add']), 'data-title' => 'Add Family Head', 'data-form' => 'familyHead','escape' => false]); ?> &nbsp;

          <?php echo $this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Export All (CSV)', ['action' => 'export', 'xlsx'], ['class' => 'btn btn-sm btn-success ms-2', 'escape' => false]); ?>

        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section class="section">

    <!-- Section Title -->
    <!--<div class="container section-title" data-aos="fade-up">
      <h2>Members List</h2>
       
    </div>  -->
    <!-- End Section Title -->
       

    <div class="container" data-aos="fade-up" data-aos-delay="100">     
      
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <!-- Search Form -->
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-2 mb-3']) ?>
          <div class="col-auto">
            <?= $this->Form->control('search', [
              'label' => false,
              'value' => $search,
              'class' => 'form-control',
              'placeholder' => 'Search ...'
            ]) ?>
          </div>
          <div class="col-auto">
            <?php echo htmlspecialchars_decode($this->Form->button('<i class="bi bi-search"></i>', ['class' => 'btn btn-primary'])); ?>
            <?= $this->Html->link('Reset', ['action' => 'members'], ['class' => 'btn btn-secondary']) ?>
          </div>
         
        <?= $this->Form->end() ?>

        
      <div class="table-responsive">
        <!-- Table -->
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-secondary">
            <tr>
              <th><?= $this->Paginator->sort('FamilyHeads.id', 'S.N') ?></th>  
              <th><?= $this->Paginator->sort('FamilyHeads.unique_id', 'Member ID') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.full_name', 'Full Name') ?></th>
              <th><?= $this->Paginator->sort('FamilyHeads.email', 'Email') ?></th>
              <th>Contact</th>
              <th><?php echo $this->Paginator->sort('FamilyHeads.gotra', 'Gotra'); ?></th>
              <th><?php echo $this->Paginator->sort('FamilyHeads.upjati', 'Upjati'); ?></th>                      
              <th><?= $this->Paginator->sort('FamilyHeads.created','Created') ?></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($familyheads->count()): ?>
            <?php foreach ($familyheads as $familyhead): 
              $familyheadID = $familyhead->id;              
              $view = $this->Html->link('<i class="bi bi-search"></i>', 'javascript:void(0)', ['class' => 'btn btn-sm btn-primary ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);
              
              $edit = $this->Html->link('<i class="bi bi-pencil"></i>','javascript:void(0)', ['class' => 'btn btn-sm btn-warning ajax-modal', 'data-url' => $this->Url->build(['action' => 'edit', $familyheadID]), 'data-title' => 'Edit Family Head', 'escape' => false]);
              $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick'=>'confirmdelete('.$familyheadID.');']));
             
            ?>
            <tr>
              <td><?= h($familyhead->id) ?></td>
              <td>
                <?php 
                  echo $this->Html->link($familyhead->unique_id, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);
                ?>
              </td>
              <td>
                <?php 
                  echo $this->Html->link($familyhead->full_name, 'javascript:void(0)', ['class' => 'ajax-modal','data-url' => $this->Url->build(['action' => 'view', $familyheadID]), 'data-title' => 'View - '.$familyhead->full_name, 'escape' => false]);
                ?>
              </td>
              <td><?= h($familyhead->email) ?></td>
              <td><?= h($familyhead->mobile ?? '') ?></td>
              <td><?= h($familyhead->gotra ?? '') ?></td>
              <td><?= h($familyhead->upjati ?? '') ?></td>
                              
              <td><?= $familyhead->created->format('d-M-Y H:i') ?></td>
              <td>
                <?php echo $view.'&nbsp;'.$edit.'&nbsp;'.$delete;?> 
              </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
              <td colspan="9" class="text-center">No records found.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
        <!-- Pagination -->
        <div class="d-flex justify-content-between">
          <div>
            <?= $this->Paginator->counter('{{current}} of {{count}}') ?>
          </div>
          <ul class="pagination">
            <?= $this->Paginator->first('<< First', ['class' => 'page-item']) ?>
            <?= $this->Paginator->prev('< Prev', ['class' => 'page-item']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-item']) ?>
            <?= $this->Paginator->next('Next >', ['class' => 'page-item']) ?>
            <?= $this->Paginator->last('Last >>', ['class' => 'page-item']) ?>
          </ul>
        </div>
    </div>
      

</section>



<!-- Ajax Edit Modal START -->
<!-- <div class="modal fade" id="ajaxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ajaxModalTitle"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="ajaxModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border"></div>
                </div>
            </div>
        </div>
    </div>
</div> -->


<!-- Ajax Edit Modal ENDS -->

<?php echo $this->Html->script('/js/validations/add-family-head.js'); ?>

<script type="text/javascript">

 /* 
window.FormValidations = {

  familyHead: function (validator) {
    validator
      .addField('#full_name', [
          { rule: 'required', errorMessage: 'परिवार प्रमुख का नाम आवश्यक है' }
      ])
      .addField('#email', [
          { rule: 'required', errorMessage: 'ई-मेल आवश्यक है' },
          { rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
      ])
      .addField('#mobile', [{ rule: 'required' }])
      .onSuccess(() => {});
  },

 userEdit: function (validator) {
    validator
      .addField('#name', [{ rule: 'required' }])
      .addField('#role', [{ rule: 'required' }]);
  }

}; */
  
/*
document.addEventListener('click', async function (e) {
    const btn = e.target.closest('.ajax-modal');
    if (!btn) return;

    const modalEl = document.getElementById('ajaxModal');
    const modalBody = document.getElementById('ajaxModalBody');
    const modalTitle = document.getElementById('ajaxModalTitle');

    modalTitle.textContent = btn.dataset.title || 'Form';

    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border"></div>
        </div>
    `;

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    const res = await fetch(btn.dataset.url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    });

    modalBody.innerHTML = await res.text();

    // 🔥 re-bind dropdown logic
    initGotraUpjati();

    // VERY IMPORTANT
    initFamilyHeadForm();   // <-- re-init JS AFTER HTML loads
});

function initGotraUpjati() {

    const gotraSelect = document.getElementById('Gotra');
    const upjatiSelect = document.getElementById('upjati');
    const dataEl = document.getElementById('upjati-data');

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

function initFamilyHeadForm() {

    const form = document.getElementById('addFamilyHeadForm');
    if (!form) return;

    //Destroy previous validation if exists
    if (window.familyHeadValidation) {
        window.familyHeadValidation.destroy();
    }

    // Init validation
    window.familyHeadValidation = new JustValidate('#addFamilyHeadForm', {
        errorFieldCssClass: 'is-invalid',
        successFieldCssClass: 'is-valid',
        errorLabelCssClass: 'text-danger',
    });

    window.familyHeadValidation
        .addField('#full_name', [
            { rule: 'required', errorMessage: 'परिवार प्रमुख का नाम आवश्यक है' }
        ])
        .addField('#email', [
            { rule: 'required', errorMessage: 'ई-मेल आवश्यक है' },
            { rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])
        .addField('#mobile', [
            { rule: 'required', errorMessage: 'मोबाईल नंबर आवश्यक है' }
        ])
        .addField('#Gender', [
            { rule: 'required', errorMessage: 'आप कौन हैं आवश्यक है' }
        ])
        .addField('#dateofbirth', [
            { rule: 'required', errorMessage: 'जन्म तिथि आवश्यक है' }
        ])
        .addField('#age', [
            { rule: 'required', errorMessage: 'आयु आवश्यक है' }
        ])
        .addField('#blood_group', [
            { rule: 'required', errorMessage: 'समूह आवश्यक है' }
        ])
        .addField('#Gotra', [
            { rule: 'required', errorMessage: 'गोत्र आवश्यक है' }
        ])
        .addField('#upjati', [
            { rule: 'required', errorMessage: 'उपजाती आवश्यक है' }
        ])
        .addField('#State', [
            { rule: 'required', errorMessage: 'राज्य चुनें' }
        ])
        .addField('#district', [
            { rule: 'required', errorMessage: 'जिला आवश्यक है' }
        ])
        .addField('#sub_district', [
            { rule: 'required', errorMessage: 'तहसील / तालुका / प्रखंड आवश्यक है' }
        ])
        .addField('#pincode', [
            { rule: 'required', errorMessage: 'पिन कोड (डाक-कोड) आवश्यक है' }
        ])
        .addField('#address', [
            { rule: 'required', errorMessage: 'पूर्ण डाक पता आवश्यक है' }
        ])
        .addField('#education', [
            { rule: 'required', errorMessage: 'शिक्षा आवश्यक है' }
        ])
        .addField('#employment', [
            { rule: 'required', errorMessage: 'रोज़गार / व्यवसाय विवरण आवश्यक है' }
        ])
        .addField('#aboutme', [
            { rule: 'required', errorMessage: 'व्यक्तित्व के बारे में आवश्यक है' }
        ])
        .onSuccess(() => {
            console.log('FORM VALIDATED, SUBMITTING...');
            submitAddForm(document.getElementById('addFamilyHeadForm'));
        });
}

async function submitAddForm(form) {
    const modalBody = document.getElementById('ajaxModalBody');

    const formData = new FormData(form);

    const res = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    if (res.headers.get('content-type')?.includes('application/json')) {
        const data = await res.json();

        // ✅ SUCCESS HANDLING
        if (data.status === 'success') {

            // 🔔 SweetAlert success
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                // ✅ Close modal
                const modalEl = document.getElementById('ajaxModal');
                bootstrap.Modal.getInstance(modalEl).hide();

                // ✅ Refresh page
                location.reload();
            });
        }
    } else {
        // Validation errors (HTML)
        modalBody.innerHTML = await res.text();

        // 🔁 Re-bind JS after error
        initGotraUpjati();
        initFamilyHeadForm();
    }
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

*/

</script>

