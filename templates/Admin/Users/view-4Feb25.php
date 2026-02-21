<?php
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>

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
            <li class="current"><b>Parichay Patra - सदस्य विवरण</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          &nbsp;

          <?php //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Back To List', ['action' => 'members'], ['class' => 'btn btn-sm btn-success ms-2'])) ?>

          <?= $this->Html->link('<i class="bi bi-arrow-left"></i> वापस', ['action' => 'members'], ['class' => 'btn btn-sm btn-secondary', 'escape' => false]) ?> &nbsp;
          <?= $this->Html->link('<i class="bi bi-pencil"></i> संपादित करें', ['action' => 'edit', $user->id], ['class' => 'btn btn-sm btn-warning', 'escape' => false]) ?> &nbsp;
          <?= $this->Html->link('<i class="bi bi-trash"></i> हटाएँ', 'javascript:void(0);', ['class' => 'btn  btn-sm btn-danger', 'escape' => false, 'onclick' => 'confirmdelete(' . (int)$user->id . ');']) ?>
          <?php //echo $this->Form->create(null, ['url' => ['action' => 'delete', $user->id], 'id' => 'delete-form-' . (int)$user->id, 'style' => 'display:none']) . $this->Form->end() ?>

        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section class="section">

   <div class="container" data-aos="fade-up" data-aos-delay="100"> 
    <div class="row d-flex justify-content-center">
      <div class="col-lg-10">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>
        <div class="d-flex justify-content-end mb-3 gap-2">
          
          
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <div><strong>सदस्य पहचान क्रमांक</strong></div>
                <div><?= h($user->unique_id) ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>ई-मेल</strong></div>
                <div><?= h($user->username) ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>निर्माण तिथि</strong></div>
                <div><?= $user->created?->format('d-M-Y H:i') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>परिवार प्रमुख का नाम</strong></div>
                <div><?= h($user->user_detail->full_name ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>मोबाईल नंबर</strong></div>
                <div><?= h($user->user_detail->mobile ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>आप कौन हैं</strong></div>
                <div><?= h($user->user_detail->gender ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>जन्म तिथि</strong></div>
                <div><?= $user->user_detail->dob?->format('d-M-Y') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>आयु</strong></div>
                <div><?= h($user->user_detail->age ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>रक्त समूह</strong></div>
                <div><?= h($user->user_detail->blood_group ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>गोत्र</strong></div>
                <div><?= h($user->user_detail->gotra ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>उपजाती</strong></div>
                <div><?= h($user->user_detail->upjati ?? '') ?></div>
              </div>
              <div class="col-md-4">
                <div><strong>राजस्थान  का  मूल गाव</strong></div>
                <div><?= h($user->user_detail->marwad_gaon ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>राज्य</strong></div>
                <div><?= h($user->user_detail->state ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>जिला</strong></div>
                <div><?= h($user->user_detail->district ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>तहसील/तालुका/प्रखंड</strong></div>
                <div><?= h($user->user_detail->sub_district ?? '') ?></div>
              </div>
              <div class="col-md-3">
                <div><strong>पिन कोड (डाक-कोड)</strong></div>
                <div><?= h($user->user_detail->pincode ?? '') ?></div>
              </div>
              <div class="col-md-12">
                <div><strong>पूर्ण डाक पता</strong></div>
                <div><?= nl2br(h($user->user_detail->address ?? '')) ?></div>
              </div>
              <div class="col-md-6">
                <div><strong>शिक्षा</strong></div>
                <div><?= h($user->user_detail->education ?? '') ?></div>
              </div>
              <div class="col-md-6">
                <div><strong>रोज़गार/व्यवसाय</strong></div>
                <div><?= h($user->user_detail->employment ?? '') ?></div>
              </div>
              <div class="col-md-12">
                <div><strong>व्यक्तित्व के बारे में</strong></div>
                <div><?= nl2br(h($user->user_detail->aboutme ?? '')) ?></div>
              </div>
            </div>
          </div>
        </div>

        <?php if (!empty($user->family_members)) : ?>
        <div class="card shadow-sm mt-4">
          <div class="card-header">
            <strong>परिवार के सदस्य</strong>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th>परिवार प्रमुख से संबंध</th>
                    <th>नाम एवं अन्य जानकारी</th>
                    <th>वैवाहिक स्थिति</th>
                    <th>वैवाहिक विवरण</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($user->family_members as $fm): ?>
                  <tr>
                    <td><?= h($fm->reletion_with_family_head ?? '') ?></td>
                    <td>
                      <div><strong>नाम:</strong> <?= h($fm->full_name ?? '') ?></div>
                      <div><?= h($fm->gender ?? '') ?>, <strong>आयु:</strong> <?= h($fm->age ?? '') ?>, <strong>रक्त समूह:</strong> <?= h($fm->blood_group ?? '') ?></div>
                      <div><strong>जन्म तिथि:</strong> <?= $fm->dob?->format('d-M-Y') ?></div>
                      <div><strong>उच्च शिक्षा:</strong> <?= h($fm->education ?? '') ?></div>
                      <div><strong>रोज़गार/व्यवसाय:</strong> <?= h($fm->employment ?? '') ?></div>
                      <div><strong>वर्तमान पता:</strong> <?= h($fm->present_address ?? '') ?></div>
                      <div><strong>व्यक्तित्व के बारे में:</strong> <?= nl2br(h($fm->aboutme ?? '')) ?></div>
                    </td>
                    <td><?= h($fm->marital_status ?? '') ?></td>
                    <td>
                      <?php if (($fm->marital_status ?? '') === 'विवाहित'): ?>
                        <div><strong>नाम:</strong> <?= h($fm->marital_full_name ?? '') ?></div>
                        <div><strong>पता:</strong> <?= nl2br(h($fm->marital_full_address ?? '')) ?></div>
                        <div><strong>गोत्र:</strong> <?= h($fm->marital_gotra ?? '') ?>, <strong>उपजाती:</strong> <?= h($fm->marital_upjati ?? '') ?></div>
                        <div><strong>नगर/शहर:</strong> <?= h($fm->marital_city ?? '') ?>, <strong>राज्य:</strong> <?= h($fm->marital_state ?? '') ?></div>
                        <div><strong>मोबाईल नंबर:</strong> <?= h($fm->marital_mobile ?? '') ?></div>
                      <?php elseif (($fm->marital_status ?? '') === 'अन्य(विधवा/विधुर)'): ?>
                        <div><strong>स्वर्गवासी पती/पत्नी:</strong> <?= h($fm->late_husband_wife ?? '') ?></div>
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
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस सदस्य को हटाना चाहते हैं? यह क्रिया वापस नहीं की जा सकती।',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएँ',
    cancelButtonText: 'रद्द करें',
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

