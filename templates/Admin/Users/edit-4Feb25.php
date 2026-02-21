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
            <li class="current"><b>Parichay Patra - सदस्य संपादन</b></li>
          </ol>
        </div>
        <div class="col-md-4 text-end">
          &nbsp;

          <?php //echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-file-earmark-spreadsheet"></i> Back To List', ['action' => 'members'], ['class' => 'btn btn-sm btn-success ms-2'])) ?>

          <?= $this->Html->link('<i class="bi bi-arrow-left"></i> वापस', ['action' => 'members'], ['class' => 'btn btn-sm btn-secondary', 'escape' => false]) ?> &nbsp;
          
          

        </div>
      </div>
    </div>
  </nav>
</div>


<!-- End Page Title -->


<section class="section">

  
  <div class="container" data-aos="fade-up" data-aos-delay="100"> 
    <div class="row d-flex justify-content-center">
      <div class="col-lg-8">
        <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?>

        <h4>परिवार प्रमुख की जानकारी </h4>

        <?= $this->Form->create($user, ['class' => 'card p-3 shadow-sm']) ?>
          <div class="row g-3">
            <div class="col-md-6">
              <?= $this->Form->control('username', ['label' => 'ई-मेल', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.mobile', ['label' => 'मोबाईल नंबर', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-8">
              <?= $this->Form->control('user_detail.full_name', ['label' => 'परिवार प्रमुख का नाम', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.gender', ['type' => 'select', 'options' => $gender, 'empty' => ' -- आप कौन हैं -- ', 'label' => 'आप कौन हैं', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.dob', ['label' => 'जन्म तिथि', 'type' => 'date', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.age', ['label' => 'आयु', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'रक्त समूह चुनें', 'label' => 'रक्त समूह', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => ' -- गोत्र चुनें -- ', 'label' => 'गोत्र', 'class' => 'form-select', 'id' => 'gotra']) ?>
            </div>
            <div class="col-md-4">
              <?php
                $currentGotra = $user->user_detail->gotra ?? null;
                $upjatiOptions = $currentGotra && isset($upjatisHindi[$currentGotra]) ? $upjatisHindi[$currentGotra] : [];
              ?>
              <?= $this->Form->control('user_detail.upjati', ['type' => 'select', 'options' => $upjatiOptions, 'empty' => ' -- उपजाती चुनें -- ', 'label' => 'उपजाती', 'class' => 'form-select', 'id' => 'upjati']) ?>
            </div>
            <div class="col-md-4">
              <?= $this->Form->control('user_detail.marwad_gaon', ['label' => 'राजस्थान  का  मूल गाव', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.state', ['type' => 'select', 'options' => $statesHindi, 'empty' => ' -- राज्य चुनें -- ', 'label' => 'राज्य', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.district', ['label' => 'जिला', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.sub_district', ['label' => 'तहसील / तालुका / प्रखंड', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
              <?= $this->Form->control('user_detail.pincode', ['label' => 'पिन कोड (डाक-कोड)', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-12">
              <?= $this->Form->control('user_detail.address', ['label' => 'पूर्ण डाक पता', 'type' => 'textarea', 'rows' => 3, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.education', ['label' => 'शिक्षा', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
              <?= $this->Form->control('user_detail.employment', ['label' => 'रोज़गार / व्यवसाय विवरण', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-12">
              <?= $this->Form->control('user_detail.aboutme', ['label' => 'व्यक्तित्व के बारे में', 'type' => 'textarea', 'rows' => 3, 'class' => 'form-control']) ?>
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-end gap-2">
            <?= $this->Html->link('रद्द करें', ['action' => 'members'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Form->button('<i class="bi bi-check2"></i> सहेजें', ['escapeTitle' => false, 'class' => 'btn btn-primary']) ?>
          </div>
        <?= $this->Form->end() ?>

          <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <strong>परिवार के सदस्य</strong>
              <a href="javascript:void(0);" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFMModal">+ परिवार के सदस्य जोड़ें</a>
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
                      <th>क्रियाएँ</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if (!empty($user->family_members)): ?>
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
                      <td class="text-nowrap">
                        <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-pencil"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-warning', 'data-bs-toggle' => 'modal', 'data-bs-target' => '#editFMModal-' . (int)$fm->id])) ?>
                        <?= htmlspecialchars_decode($this->Html->link('<i class="bi bi-trash"></i>', 'javascript:void(0);', ['class' => 'btn btn-sm btn-danger', 'onclick' => 'confirmDeleteFamilyMember(' . (int)$fm->id . ');'])) ?>
                        <?= $this->Form->create(null, ['url' => ['action' => 'deleteFamilyMember', $user->id, $fm->id], 'id' => 'delete-fm-form-' . (int)$fm->id, 'style' => 'display:none']) . $this->Form->end() ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center">कोई परिवार सदस्य नहीं मिले।</td>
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
        <h5 class="modal-title" id="addFMLabel">परिवार सदस्य जोड़ें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <?= $this->Form->control('reletion_with_family_head', ['type' => 'select', 'options' => $reletionHindi, 'empty' => ' -- परिवार प्रमुख से संबंध चुनें -- ', 'label' => 'परिवार प्रमुख से संबंध', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('full_name', ['label' => 'पूरा नाम', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('gender', ['type' => 'select', 'options' => $gender, 'empty' => ' -- आप कौन हैं -- ', 'label' => 'आप कौन हैं', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('age', ['label' => 'आयु', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('dob', ['label' => 'जन्म तिथि', 'type' => 'date', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'रक्त समूह चुनें', 'label' => 'रक्त समूह', 'class' => 'form-select']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('education', ['label' => 'उच्च शिक्षा', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('employment', ['label' => 'रोज़गार / व्यवसाय विवरण', 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('present_address', ['label' => 'वर्तमान पता', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('aboutme', ['label' => 'व्यक्तित्व के बारे में', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('marital_status', ['type' => 'select', 'options' => $marital_statuses, 'empty' => ' -- वैवाहिक स्थिति चुनें -- ', 'label' => 'वैवाहिक स्थिति', 'class' => 'form-select', 'id' => 'addfm_marital_status']) ?>
          </div>
          <div class="col-md-12" id="addfm_lateDiv" style="display:none;">
            <?= $this->Form->control('late_husband_wife', ['label' => 'स्वर्गवासी पती/पत्नी का नाम', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
          </div>
          <div class="col-md-12" id="addfm_ifMarried" style="display:none;">
            <div class="row g-3">
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_name', ['label' => 'पति/पत्नी का नाम', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_address', ['label' => 'ससुराल/मायका पूर्ण डाक पता', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => ' -- गोत्र चुनें -- ', 'label' => 'पति/पत्नी का गोत्र', 'class' => 'form-select', 'id' => 'addfm_marital_gotra']) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_upjati', ['type' => 'select', 'options' => [], 'empty' => ' -- उपजाती चुनें -- ', 'label' => 'पति/पत्नी की उपजाती', 'class' => 'form-select', 'id' => 'addfm_marital_upjati']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_city', ['label' => 'नगर/शहर', 'class' => 'form-control']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_state', ['type' => 'select', 'options' => $statesHindi, 'empty' => ' -- राज्य चुनें -- ', 'label' => 'राज्य', 'class' => 'form-select']) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_mobile', ['label' => 'मोबाईल नंबर', 'class' => 'form-control']) ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सहेजें</button>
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
        <h5 class="modal-title" id="editFMLabel-<?= (int)$fm->id ?>">परिवार सदस्य संपादित करें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <?= $this->Form->control('reletion_with_family_head', ['type' => 'select', 'options' => $reletionHindi, 'empty' => ' -- परिवार प्रमुख से संबंध चुनें -- ', 'label' => 'परिवार प्रमुख से संबंध', 'class' => 'form-select', 'value' => $fm->reletion_with_family_head]) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('full_name', ['label' => 'पूरा नाम', 'class' => 'form-control', 'value' => $fm->full_name]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('gender', ['type' => 'select', 'options' => $gender, 'empty' => ' -- आप कौन हैं -- ', 'label' => 'आप कौन हैं', 'class' => 'form-select', 'value' => $fm->gender]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('age', ['label' => 'आयु', 'class' => 'form-control', 'value' => $fm->age]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('dob', ['label' => 'जन्म तिथि', 'type' => 'date', 'class' => 'form-control', 'value' => $fm->dob?->format('Y-m-d')]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('blood_group', ['type' => 'select', 'options' => $bloodGroups, 'empty' => 'रक्त समूह चुनें', 'label' => 'रक्त समूह', 'class' => 'form-select', 'value' => $fm->blood_group]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('education', ['label' => 'उच्च शिक्षा', 'class' => 'form-control', 'value' => $fm->education]) ?>
          </div>
          <div class="col-md-4">
            <?= $this->Form->control('employment', ['label' => 'रोज़गार / व्यवसाय विवरण', 'class' => 'form-control', 'value' => $fm->employment]) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('present_address', ['label' => 'वर्तमान पता', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control', 'value' => $fm->present_address]) ?>
          </div>
          <div class="col-md-12">
            <?= $this->Form->control('aboutme', ['label' => 'व्यक्तित्व के बारे में', 'type' => 'textarea', 'rows' => 2, 'class' => 'form-control', 'value' => $fm->aboutme]) ?>
          </div>
          <div class="col-md-6">
            <?= $this->Form->control('marital_status', ['type' => 'select', 'options' => $marital_statuses, 'empty' => ' -- वैवाहिक स्थिति चुनें -- ', 'label' => 'वैवाहिक स्थिति', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_status', 'value' => $fm->marital_status]) ?>
          </div>
          <div class="col-md-12" id="editfm_<?= (int)$fm->id ?>_lateDiv" style="display:none;">
            <?= $this->Form->control('late_husband_wife', ['label' => 'स्वर्गवासी पती/पत्नी का नाम', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->late_husband_wife]) ?>
          </div>
          <div class="col-md-12" id="editfm_<?= (int)$fm->id ?>_ifMarried" style="display:none;">
            <div class="row g-3">
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_name', ['label' => 'पति/पत्नी का नाम', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->marital_full_name]) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_full_address', ['label' => 'ससुराल/मायका पूर्ण डाक पता', 'type' => 'textarea', 'rows' => 1, 'class' => 'form-control', 'value' => $fm->marital_full_address]) ?>
              </div>
              <div class="col-md-6">
                <?= $this->Form->control('marital_gotra', ['type' => 'select', 'options' => $gotraHindi, 'empty' => ' -- गोत्र चुनें -- ', 'label' => 'पति/पत्नी का गोत्र', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_gotra', 'value' => $fm->marital_gotra]) ?>
              </div>
              <div class="col-md-6">
                <?php $mUpjatis = isset($upjatisHindi[$fm->marital_gotra ?? '']) ? $upjatisHindi[$fm->marital_gotra] : []; ?>
                <?= $this->Form->control('marital_upjati', ['type' => 'select', 'options' => $mUpjatis, 'empty' => ' -- उपजाती चुनें -- ', 'label' => 'पति/पत्नी की उपजाती', 'class' => 'form-select', 'id' => 'editfm_'.(int)$fm->id.'_marital_upjati', 'value' => $fm->marital_upjati]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_city', ['label' => 'नगर/शहर', 'class' => 'form-control', 'value' => $fm->marital_city]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_state', ['type' => 'select', 'options' => $statesHindi, 'empty' => ' -- राज्य चुनें -- ', 'label' => 'राज्य', 'class' => 'form-select', 'value' => $fm->marital_state]) ?>
              </div>
              <div class="col-md-4">
                <?= $this->Form->control('marital_mobile', ['label' => 'मोबाईल नंबर', 'class' => 'form-control', 'value' => $fm->marital_mobile]) ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">परिवर्तन सहेजें</button>
      </div>
    <?= $this->Form->end() ?>
  </div>
</div>
<?php endforeach; ?>

<script type="text/javascript">
  // SweetAlert delete for family members
  function confirmDeleteFamilyMember(memberID) {
    Swal.fire({
      title: 'क्या आप सुनिश्चित हैं?',
      text: 'क्या आप इस परिवार के सदस्य को हटाना चाहते हैं? यह क्रिया वापस नहीं की जा सकती।',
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
    const empty = document.createElement('option'); empty.value = ''; empty.textContent = ' -- उपजाती चुनें -- '; addMaritalUpjati.appendChild(empty);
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
      const empty = document.createElement('option'); empty.value = ''; empty.textContent = ' -- उपजाती चुनें -- '; upjatiEl.appendChild(empty);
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
