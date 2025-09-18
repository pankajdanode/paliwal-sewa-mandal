<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
// Options used in create page as well
$gender = Configure::read('gender');
$statesHindi = Configure::read('states');
$gotraHindi = Configure::read('gotras');
$upjatisHindi = Configure::read('upjatis');
$bloodGroups = Configure::read('blood_groups');
$reletionHindi = Configure::read('reletions');
$marital_statuses = Configure::read('marital_statuses');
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
    <h2>Members Edit</h2>
       
  </div>
  <!-- End Section Title -->       

  <div class="container" data-aos="fade-up" data-aos-delay="100"> 
    <div class="row d-flex justify-content-center">
      <div class="col-lg-8">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
        <?= $this->Form->create($user, ['class' => 'card p-3 shadow-sm']) ?>
          <div class="row g-3">
            <div class="col-md-6">
              <?= $this->Form->control('username', ['label' => 'Email', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.mobile', ['label' => 'Mobile', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-8">
              <?= $this->Form->control('user_detail.full_name', ['label' => 'Full Name', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.gender', ['type' => 'select', 'options' => $gender, 'empty' => 'Select Gender', 'label' => 'Gender', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.dob', ['label' => 'Date of Birth', 'type' => 'date', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.age', ['label' => 'Age', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'Select Blood Group', 'label' => 'Blood Group', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => 'Select Gotra', 'label' => 'Gotra', 'class' => 'form-select', 'id' => 'gotra']) ?>
            </div>
            <div class="col-md-4">
              <?php
                $currentGotra = $user->user_detail->gotra ?? null;
                $upjatiOptions = $currentGotra && isset($upjatisHindi[$currentGotra]) ? $upjatisHindi[$currentGotra] : [];
              ?>
              <?= $this->Form->control('user_detail.upjati', ['type' => 'select', 'options' => $upjatiOptions, 'empty' => 'Select Upjati', 'label' => 'Upjati', 'class' => 'form-select', 'id' => 'upjati']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.marwad_gaon', ['label' => 'Marwad Gaon (Native Place in Rajasthan)', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.state', ['type' => 'select', 'options' => $statesHindi, 'empty' => 'Select State', 'label' => 'State', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.district', ['label' => 'District', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.sub_district', ['label' => 'Tehsil / Taluka / Block', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.pincode', ['label' => 'Pincode', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-12">
              <?= $this->Form->control('user_detail.address', ['label' => 'Full Postal Address', 'type' => 'textarea', 'rows' => 3, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.education', ['label' => 'Education', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.employment', ['label' => 'Employment / Occupation', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-12">
              <?= $this->Form->control('user_detail.aboutme', ['label' => 'About', 'type' => 'textarea', 'rows' => 3, 'class' => 'form-control']) ?>
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-end gap-2">
            <?= $this->Html->link('Cancel', ['action' => 'members'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Form->button('<i class="bi bi-check2"></i> Save', ['escapeTitle' => false, 'class' => 'btn btn-primary']) ?>
          </div>
        <?= $this->Form->end() ?>

          <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <strong>Family Members</strong>
              <a href="javascript:void(0);" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFMModal">+ Add Family Member</a>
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
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if (!empty($user->family_members)): ?>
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
                      <td class="text-nowrap">
                        <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-warning', 'data-bs-toggle' => 'modal', 'data-bs-target' => '#editFMModal-' . (int)$fm->id])) ?>
                        <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick' => 'confirmDeleteFamilyMember(' . (int)$fm->id . ');'])) ?>
                        <?= $this->Form->create(null, ['url' => ['action' => 'deleteFamilyMember', $user->id, $fm->id], 'id' => 'delete-fm-form-' . (int)$fm->id, 'style' => 'display:none']) . $this->Form->end() ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center">No family members found.</td>
                    </tr>
                  <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
      </div>
    </div>
  </div>
      

</section>






<!-- SweetAlert2 START -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Add Family Member Modal -->
<div class="modal fade" id="addFMModal" tabindex="-1" aria-labelledby="addFMLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <?= $this->Form->create(null, ['url' => ['action' => 'addFamilyMember', $user->id], 'class' => 'modal-content']) ?>
      <div class="modal-header">
        <h5 class="modal-title" id="addFMLabel">Add Family Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <?= $this->Form->control('reletion_with_family_head', ['type' => 'select', 'options' => $reletionHindi, 'empty' => 'Select Relation', 'label' => 'Relation', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('full_name', ['label' => 'Full Name', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('gender', ['type' => 'select', 'options' => $gender, 'empty' => 'Select Gender', 'label' => 'Gender', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('age', ['label' => 'Age', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('dob', ['label' => 'Date of Birth', 'type' => 'date', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'Select Blood Group', 'label' => 'Blood Group', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('education', ['label' => 'Education', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('employment', ['label' => 'Employment / Occupation', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('present_address', ['label' => 'Present Address', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('aboutme', ['label' => 'About', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('marital_status', ['type' => 'select', 'options' => $marital_statuses, 'empty' => 'Select Marital Status', 'label' => 'Marital Status', 'class' => 'form-select', 'id' => 'addfm_marital_status']) ?>
          </div>
          <div class="col-md-12" id="addfm_lateDiv" style="display:none;">
            <?= $this->Form->control('late_husband_wife', ['label' => 'Late Husband/Wife Name', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12" id="addfm_ifMarried" style="display:none;">
            <div class="row g-3">
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_name', ['label' => 'Spouse Name', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_address', ['label' => 'Spouse Address', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => 'Select Gotra', 'label' => 'Spouse Gotra', 'class' => 'form-select', 'id' => 'addfm_marital_gotra']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_upjati', ['type' => 'select', 'options' => [], 'empty' => 'Select Upjati', 'label' => 'Spouse Upjati', 'class' => 'form-select', 'id' => 'addfm_marital_upjati']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_city', ['label' => 'Spouse City', 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_state', ['type' => 'select', 'options' => $statesHindi, 'empty' => 'Select State', 'label' => 'Spouse State', 'class' => 'form-select']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_mobile', ['label' => 'Spouse Mobile', 'class' => 'form-control']) ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    <?= $this->Form->end() ?>
  </div>
  </div>

<!-- Edit Family Member Modals -->
<?php foreach ($user->family_members as $fm): ?>
<div class="modal fade" id="editFMModal-<?= (int)$fm->id ?>" tabindex="-1" aria-labelledby="editFMLabel-<?= (int)$fm->id ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <?= $this->Form->create(null, ['url' => ['action' => 'updateFamilyMember', $user->id, $fm->id], 'class' => 'modal-content']) ?>
      <div class="modal-header">
        <h5 class="modal-title" id="editFMLabel-<?= (int)$fm->id ?>">Edit Family Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <?= $this->Form->control('reletion_with_family_head', ['type' => 'select', 'options' => $reletionHindi, 'empty' => 'Select Relation', 'label' => 'Relation', 'class' => 'form-select', 'value' => $fm->reletion_with_family_head]) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('full_name', ['label' => 'Full Name', 'class' => 'form-control', 'value' => $fm->full_name]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('gender', ['type' => 'select', 'options' => $gender, 'empty' => 'Select Gender', 'label' => 'Gender', 'class' => 'form-select', 'value' => $fm->gender]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('age', ['label' => 'Age', 'class' => 'form-control', 'value' => $fm->age]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('dob', ['label' => 'Date of Birth', 'type' => 'date', 'class' => 'form-control', 'value' => $fm->dob?->format('Y-m-d')]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'Select Blood Group', 'label' => 'Blood Group', 'class' => 'form-select', 'value' => $fm->blood_group]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('education', ['label' => 'Education', 'class' => 'form-control', 'value' => $fm->education]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('employment', ['label' => 'Employment / Occupation', 'class' => 'form-control', 'value' => $fm->employment]) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('present_address', ['label' => 'Present Address', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control', 'value' => $fm->present_address]) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('aboutme', ['label' => 'About', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control', 'value' => $fm->aboutme]) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('marital_status', ['type' => 'select', 'options' => $marital_statuses, 'empty' => 'Select Marital Status', 'label' => 'Marital Status', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_status', 'value' => $fm->marital_status]) ?>
          </div>
          <div class="col-md-12" id="editfm_<?= (int)$fm->id ?>_lateDiv" style="display:none;">
            <?= $this->Form->control('late_husband_wife', ['label' => 'Late Husband/Wife Name', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->late_husband_wife]) ?>
          </div>
          <div class="col-md-12" id="editfm_<?= (int)$fm->id ?>_ifMarried" style="display:none;">
            <div class="row g-3">
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_name', ['label' => 'Spouse Name', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->marital_full_name]) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_address', ['label' => 'Spouse Address', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->marital_full_address]) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => 'Select Gotra', 'label' => 'Spouse Gotra', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_gotra', 'value' => $fm->marital_gotra]) ?>
              </div>
              <div class="col-md-6">
                <?php $mUpjatis = isset($upjatisHindi[$fm->marital_gotra ?? '']) ? $upjatisHindi[$fm->marital_gotra] : []; ?>
                <?= $this->Form->control('marital_upjati', ['type' => 'select', 'options' => $mUpjatis, 'empty' => 'Select Upjati', 'label' => 'Spouse Upjati', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_upjati', 'value' => $fm->marital_upjati]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_city', ['label' => 'Spouse City', 'class' => 'form-control', 'value' => $fm->marital_city]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_state', ['type' => 'select', 'options' => $statesHindi, 'empty' => 'Select State', 'label' => 'Spouse State', 'class' => 'form-select', 'value' => $fm->marital_state]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_mobile', ['label' => 'Spouse Mobile', 'class' => 'form-control', 'value' => $fm->marital_mobile]) ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    <?= $this->Form->end() ?>
  </div>
</div>
<?php endforeach; ?>

<script type="text/javascript">
  // SweetAlert delete for family members
  function confirmDeleteFamilyMember(memberID) {
    Swal.fire({
      title: 'Are you sure?',
      text: 'Delete this family member? This action cannot be undone.',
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
        const form = document.getElementById('delete-fm-form-' + memberID);
        if (form) form.submit();
      }
    });
  }

  // Toggle marital sections for Add modal
  const addStatus = document.getElementById('addfm_marital_status');
  const addIfMarried = document.getElementById('addfm_ifMarried');
  const addLateDiv = document.getElementById('addfm_lateDiv');
  function toggleAddMarital() {
    const v = addStatus ? addStatus.value : '';
    if (!addIfMarried || !addLateDiv) return;
    addIfMarried.style.display = (v === 'विवाहित') ? 'block' : 'none';
    addLateDiv.style.display = (v === 'अन्य(विधवा/विधुर)') ? 'block' : 'none';
  }
  if (addStatus) { addStatus.addEventListener('change', toggleAddMarital); toggleAddMarital(); }

  // Dynamic upjati for Add modal marital gotra
  const upjatisMap = <?= json_encode($upjatisHindi) ?>;
  const addMaritalGotra = document.getElementById('addfm_marital_gotra');
  const addMaritalUpjati = document.getElementById('addfm_marital_upjati');
  function populateAddMaritalUpjati() {
    if (!addMaritalGotra || !addMaritalUpjati) return;
    const g = addMaritalGotra.value;
    const opts = (g && upjatisMap[g]) ? upjatisMap[g] : {};
    while (addMaritalUpjati.firstChild) addMaritalUpjati.removeChild(addMaritalUpjati.firstChild);
    const empty = document.createElement('option'); empty.value = ''; empty.textContent = 'Select Upjati'; addMaritalUpjati.appendChild(empty);
    Object.keys(opts).forEach(k => { const o = document.createElement('option'); o.value = k; o.textContent = opts[k]; addMaritalUpjati.appendChild(o); });
  }
  if (addMaritalGotra) { addMaritalGotra.addEventListener('change', populateAddMaritalUpjati); populateAddMaritalUpjati(); }

  // Toggle marital sections and dynamic upjati for each Edit modal
  <?php foreach ($user->family_members as $fm): $fid = (int)$fm->id; ?>
  (function(){
    const statusEl = document.getElementById('editfm_<?= $fid ?>_marital_status');
    const marriedEl = document.getElementById('editfm_<?= $fid ?>_ifMarried');
    const lateEl = document.getElementById('editfm_<?= $fid ?>_lateDiv');
    function toggle() {
      const v = statusEl ? statusEl.value : '';
      if (!marriedEl || !lateEl) return;
      marriedEl.style.display = (v === 'विवाहित') ? 'block' : 'none';
      lateEl.style.display = (v === 'अन्य(विधवा/विधुर)') ? 'block' : 'none';
    }
    if (statusEl) { statusEl.addEventListener('change', toggle); toggle(); }

    const gotraEl = document.getElementById('editfm_<?= $fid ?>_marital_gotra');
    const upjatiEl = document.getElementById('editfm_<?= $fid ?>_marital_upjati');
    function populate() {
      if (!gotraEl || !upjatiEl) return;
      const g = gotraEl.value; const opts = (g && upjatisMap[g]) ? upjatisMap[g] : {};
      while (upjatiEl.firstChild) upjatiEl.removeChild(upjatiEl.firstChild);
      const empty = document.createElement('option'); empty.value = ''; empty.textContent = 'Select Upjati'; upjatiEl.appendChild(empty);
      Object.keys(opts).forEach(k => { const o = document.createElement('option'); o.value = k; o.textContent = opts[k]; upjatiEl.appendChild(o); });
      // Set current value
      <?php if (!empty($fm->marital_upjati)): ?>
      upjatiEl.value = <?= json_encode($fm->marital_upjati) ?>;
      <?php endif; ?>
    }
    if (gotraEl) { gotraEl.addEventListener('change', populate); populate(); }
  })();
  <?php endforeach; ?>
</script>

<script type="text/javascript">
   
  (() => {
    'use strict';    
      
  

  })();


</script>

<script type="text/javascript">
   
  (() => {
    'use strict';
    // Dynamically populate Upjati based on selected Gotra
    const upjatis = <?= json_encode($upjatisHindi) ?>;
    const gotraEl = document.getElementById('gotra');
    const upjatiEl = document.getElementById('upjati');
    function populateUpjati() {
      if (!gotraEl || !upjatiEl) return;
      const g = gotraEl.value;
      const opts = (g && upjatis[g]) ? upjatis[g] : {};
      // Clear existing
      while (upjatiEl.firstChild) upjatiEl.removeChild(upjatiEl.firstChild);
      const empty = document.createElement('option');
      empty.value = '';
      empty.textContent = 'Select Upjati';
      upjatiEl.appendChild(empty);
      Object.keys(opts).forEach(key => {
        const opt = document.createElement('option');
        opt.value = key;
        opt.textContent = opts[key];
        upjatiEl.appendChild(opt);
      });
      // Try to retain previous value if exists
      if (upjatiEl.dataset.current) {
        upjatiEl.value = upjatiEl.dataset.current;
      }
    }
    if (upjatiEl) {
      upjatiEl.dataset.current = upjatiEl.value;
    }
    if (gotraEl) {
      gotraEl.addEventListener('change', populateUpjati);
    }
  })();
</script>
