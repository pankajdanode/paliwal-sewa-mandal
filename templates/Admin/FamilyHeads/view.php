<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();

$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); 
//print_r($marital_statuses); exit; 
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;
$dob = date("d-m-Y", strtotime($familyHead->dob));

?>

<?php if (!empty($familyHead)) : ?>

<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
       परिवार प्रमुख की जाणकारी 
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      

      <div class="accordion-body">

                    <div class="card border-0 shadow-sm small">
                      <div class="card-body p-3">

                        <div class="row g-2">

                          <!-- Row 1 -->
                          <div class="col-md-3">
                            <span class="text-muted">नाम:</span>
                            <span class="fw-semibold"><?= h($familyHead->full_name ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मोबाइल:</span>
                            <span class="fw-semibold"><?= h($familyHead->mobile ?? '') ?></span>
                          </div>

                          <!-- Row 2 -->
                          <div class="col-md-3">
                            <span class="text-muted">ईमेल:</span>
                            <span class="fw-semibold"><?= h($familyHead->email ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">लिंग:</span>
                            <span class="badge bg-info text-dark"><?= h($familyHead->gender ?? '') ?></span>
                          </div>

                          <!-- Row 3 -->
                          <div class="col-md-3">
                            <span class="text-muted">जन्म तिथि:</span>
                            <span class="fw-semibold"><?php echo $dob; ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">आयु:</span>
                            <span class="fw-semibold"><?= h($familyHead->age ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">रक्त समूह:</span>
                            <span class="badge bg-danger"><?= h($familyHead->blood_group ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">गोत्र:</span>
                            <span class="fw-semibold"><?= h($familyHead->gotra ?? '') ?></span>
                          </div>

                          <!-- Row 4 -->
                          <div class="col-md-3">
                            <span class="text-muted">उपजाती:</span>
                            <span class="fw-semibold"><?= h($familyHead->upjati ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">मूल गांव:</span>
                            <span class="fw-semibold"><?= h($familyHead->marwad_gaon ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">राज्य:</span>
                            <span class="fw-semibold"><?= h($familyHead->state ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">जिला:</span>
                            <span class="fw-semibold"><?= h($familyHead->district ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">तहसील/तालुका/प्रखंड:</span>
                            <span class="fw-semibold"><?= h($familyHead->sub_district ?? '') ?></span>
                          </div>
                          <div class="col-md-3">
                            <span class="text-muted">पिन कोड:</span>
                            <span class="fw-semibold"><?= h($familyHead->pincode ?? '') ?></span>
                          </div>

                          <div class="col-md-3">
                            <span class="text-muted">शिक्षा:</span>
                            <span class="fw-semibold"><?= h($familyHead->education ?? '') ?></span>
                          </div>

                          <!-- Row 5 -->
                          <div class="col-md-3">
                            <span class="text-muted">व्यवसाय:</span>
                            <span class="fw-semibold"><?= h($familyHead->employment ?? '') ?></span>
                          </div>
                          <div class="col-md-6">
                            <span class="text-muted">पता:</span>
                            <span class="fw-semibold"><?= h($familyHead->address ?? '') ?></span>
                          </div>
                          <div class="col-md-12">
                            <span class="text-muted">व्यक्तित्व के बारे में:</span>
                            <span class="fw-semibold"><?= h($familyHead->aboutme ?? '') ?></span>
                          </div>

                        </div>

                      </div>
                    </div>

                  </div>
                  
                </div>

    </div>
  </div>
  
</div>


        
<div class="card-header mt-3 mb-3 d-flex align-items-center justify-content-between">

    <h5 class="mb-0">परिवार के सदस्य</h5>

    <?php echo $this->Html->link(
        '<i class="bi bi-person-fill-add"></i> परिवार के सदस्य जोड़ें',
        'javascript:void(0)',
        [
            'class' => 'btn btn-sm btn-warning ajax-modal',
            'data-url' => $this->Url->build(['action' => 'addFamilyMember', $familyHead->id]),
            'data-title' => 'Add Family Member - '.$familyHead->full_name,
            'data-form' => 'familyMember',
            'escape' => false
        ]
    ); ?>

</div>

          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead>
                  <tr>
                    <th width="5%">SR.N</th>
                    <th width="10%">परिवार प्रमुख से संबंध</th>
                    <th width="30%">नाम एवं अन्य जानकारी</th>
                    <th width="10%">वैवाहिक स्थिति</th>
                    <th width="30%">वैवाहिक विवरण</th>
                    <th width="20%">Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($familyHead->family_members as $fm): 
                  $i=1;  
                  $edit = $this->Html->link(
                      '<i class="bi bi-pencil"></i>',
                      'javascript:void(0)',
                      [
                          'class' => 'btn btn-sm btn-primary ajax-modal',
                          'data-url' => $this->Url->build(['action' => 'editFamilyMember', $fm->id]),
                          'data-title' => 'Edit Family Member - '.$fm->full_name,
                          'data-form' => 'familyMember',
                          'escape' => false
                      ]
                  );
                  $delete = htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger ajax-delete', 'data-url' => $this->Url->build(['action' => 'deleteFamilyMember', $fm->id]), 'data-title'=>"Delete Family Member", 'data-text'=>"This record will be permanently deleted"]));
                ?>
                  <tr>
                    <td valign="top"><?php echo $i; ?></td>
                    <td valign="top"><?= h($fm->reletion_with_family_head ?? '') ?></td>
                    <td valign="top">
                      <div><strong>नाम:</strong> <?= h($fm->full_name ?? '') ?></div>
                      <div><?= h($fm->gender ?? '') ?>, <strong>आयु:</strong> <?= h($fm->age ?? '') ?>, <strong>रक्त समूह:</strong> <?= h($fm->blood_group ?? '') ?></div>
                      <div><strong>जन्म तिथि:</strong> <?= $fm->dob?->format('d-M-Y') ?></div>
                      <div><strong>उच्च शिक्षा:</strong> <?= h($fm->education ?? '') ?></div>
                      <div><strong>रोज़गार/व्यवसाय:</strong> <?= h($fm->employment ?? '') ?></div>
                      <div><strong>वर्तमान पता:</strong> <?= h($fm->present_address ?? '') ?></div>
                      <div><strong>व्यक्तित्व के बारे में:</strong> <?= nl2br(h($fm->aboutme ?? '')) ?></div>
                    </td>
                    <td valign="top"><?= h($fm->marital_status ?? '') ?></td>
                    <td valign="top">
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

                    <td valign="top">
                      <?php echo $edit.'&nbsp;'.$delete;?>
                    </td>

                  </tr>
                <?php 
                $i++;
                endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
     
        <?php endif; ?>

<!-- Modal with Add Family Member Form END -->






