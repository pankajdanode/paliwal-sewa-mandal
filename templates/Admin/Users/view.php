<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

<!-- Page Title -->

<div class="page-title">

   <!--<nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><?php //echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> Home','/',['title'=>'Home','class'=>''])); ?></li>
        <li class="current">Members</li>
      </ol>
    </div>
  </nav> -->
</div>

<!-- End Page Title -->


<section class="section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Members View</h2>
       
  </div>
  <!-- End Section Title -->       

  <div class="container" data-aos="fade-up" data-aos-delay="100"> 
    <div class="row d-flex justify-content-center">
      <div class="col-lg-10">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
        <div class="d-flex justify-content-end mb-3 gap-2">
          <?= $this->Html->link('<i class="bi bi-arrow-left"></i> Back', ['action' => 'members'], ['class' => 'btn btn-secondary', 'escape' => false]) ?>
          <?= $this->Html->link('<i class="bi bi-pencil"></i> Edit', ['action' => 'edit', $user->id], ['class' => 'btn btn-warning', 'escape' => false]) ?>
          <?= $this->Html->link('<i class="bi bi-trash"></i> Delete', 'javascript:void(0);', ['class' => 'btn btn-danger', 'escape' => false, 'onclick' => 'confirmdelete(' . (int)$user->id . ');']) ?>
          <?= $this->Form->create(null, ['url' => ['action' => 'delete', $user->id], 'id' => 'delete-form-' . (int)$user->id, 'style' => 'display:none']) . $this->Form->end() ?>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <div><strong>Member ID</strong></div>
                <div><?= h($user->unique_id) ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Email</strong></div>
                <div><?= h($user->username) ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Created</strong></div>
                <div><?= $user->created?->format('d-M-Y H:i') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Full Name</strong></div>
                <div><?= h($user->user_detail->full_name ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Mobile</strong></div>
                <div><?= h($user->user_detail->mobile ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Gender</strong></div>
                <div><?= h($user->user_detail->gender ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Date of Birth</strong></div>
                <div><?= $user->user_detail->dob?->format('d-M-Y') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Age</strong></div>
                <div><?= h($user->user_detail->age ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Blood Group</strong></div>
                <div><?= h($user->user_detail->blood_group ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Gotra</strong></div>
                <div><?= h($user->user_detail->gotra ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Upjati</strong></div>
                <div><?= h($user->user_detail->upjati ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>Marwad Gaon</strong></div>
                <div><?= h($user->user_detail->marwad_gaon ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>State</strong></div>
                <div><?= h($user->user_detail->state ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>District</strong></div>
                <div><?= h($user->user_detail->district ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>Tehsil/Taluka/Block</strong></div>
                <div><?= h($user->user_detail->sub_district ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>Pincode</strong></div>
                <div><?= h($user->user_detail->pincode ?? '') ?></div>
              </div>
              <div class="col-md-12">
                <div><strong>Full Postal Address</strong></div>
                <div><?= nl2br(h($user->user_detail->address ?? '')) ?></div>
              </div>
              <div class="col-md-6">
                <div><strong>Education</strong></div>
                <div><?= h($user->user_detail->education ?? '') ?></div>
              </div>
              <div class="col-md-6">
                <div><strong>Employment/Occupation</strong></div>
                <div><?= h($user->user_detail->employment ?? '') ?></div>
              </div>
              <div class="col-md-12">
                <div><strong>About</strong></div>
                <div><?= nl2br(h($user->user_detail->aboutme ?? '')) ?></div>
              </div>
            </div>
          </div>
        </div>

        <?php if (!empty($user->family_members)) : ?>
        <div class="card shadow-sm mt-4">
          <div class="card-header">
            <strong>Family Members</strong>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>Relation</th>
                    <th>Name & Info</th>
                    <th>Marital Status</th>
                    <th>Marital Details</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($user->family_members as $fm): ?>
                  <tr>
                    <td><?= h($fm->reletion_with_family_head ?? '') ?></td>
                    <td>
                      <div><strong>Name:</strong> <?= h($fm->full_name ?? '') ?></div>
                      <div><?= h($fm->gender ?? '') ?>, <strong>Age:</strong> <?= h($fm->age ?? '') ?>, <strong>Blood Group:</strong> <?= h($fm->blood_group ?? '') ?></div>
                      <div><strong>DOB:</strong> <?= $fm->dob?->format('d-M-Y') ?></div>
                      <div><strong>Education:</strong> <?= h($fm->education ?? '') ?></div>
                      <div><strong>Employment:</strong> <?= h($fm->employment ?? '') ?></div>
                      <div><strong>Present Address:</strong> <?= h($fm->present_address ?? '') ?></div>
                      <div><strong>About:</strong> <?= nl2br(h($fm->aboutme ?? '')) ?></div>
                    </td>
                    <td><?= h($fm->marital_status ?? '') ?></td>
                    <td>
                      <?php if (($fm->marital_status ?? '') === 'विवाहित'): ?>
                        <div><strong>Name:</strong> <?= h($fm->marital_full_name ?? '') ?></div>
                        <div><strong>Address:</strong> <?= nl2br(h($fm->marital_full_address ?? '')) ?></div>
                        <div><strong>Gotra:</strong> <?= h($fm->marital_gotra ?? '') ?>, <strong>Upjati:</strong> <?= h($fm->marital_upjati ?? '') ?></div>
                        <div><strong>City:</strong> <?= h($fm->marital_city ?? '') ?>, <strong>State:</strong> <?= h($fm->marital_state ?? '') ?></div>
                        <div><strong>Mobile:</strong> <?= h($fm->marital_mobile ?? '') ?></div>
                      <?php elseif (($fm->marital_status ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                        <div><strong>Late Spouse:</strong> <?= h($fm->late_husband_wife ?? '') ?></div>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
      

</section>






<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<script type="text/javascript">
   
  (() => {
    'use strict';    
      
  

  })();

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
      const form = document.getElementById('delete-form-' + userID);
      if (form) form.submit();
    }
  });
}

</script>

