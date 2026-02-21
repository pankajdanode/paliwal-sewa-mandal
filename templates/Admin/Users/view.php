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

?>
<!-- Modal with Add Family Member Form STARTS -->
<?php if (!empty($user->family_members)) : ?>

<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
       परिवार प्रमुख की जाणकारी 
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">

        <ul class="list-group">
          <li class="list-group-item">
            <strong>पुरा नाम </strong> - <?= h($user->user_detail->full_name ?? '') ?>, 
            <strong>सदस्य पहचान क्रमांक</strong> - <?= h($user->unique_id) ?>
          </li>
          
          <li class="list-group-item">
            <strong>मोबाईल नंबर</strong> - <?= h($user->user_detail->mobile ?? '') ?>,
            <strong>ई-मेल</strong> - <?= h($user->username) ?> , 
            <strong>निर्माण तिथि</strong> - <?= $user->created?->format('d-M-Y H:i') ?> , 
          </li>
          <li class="list-group-item">
            
            <strong>आप कौन हैं</strong> - <?= h($user->user_detail->gender ?? '') ?>, 
            <strong>जन्म तिथि</strong> - <?= $user->user_detail->dob?->format('d-M-Y') ?>
            <strong>आयु</strong> - <?= h($user->user_detail->age ?? '') ?> , 
            <strong>रक्त समूह</strong> - <?= h($user->user_detail->blood_group ?? '') ?>


          </li>
          <li class="list-group-item">
            <strong>गोत्र</strong> - <?= h($user->user_detail->gotra ?? '') ?> , 
            <strong>उपजाती</strong> - <?= h($user->user_detail->upjati ?? '') ?> , 
            <strong>राजस्थान  का  मूल गाव</strong> - <?= h($user->user_detail->marwad_gaon ?? '') ?>


          </li>
          <li class="list-group-item">
            <strong>राज्य</strong> - <?= h($user->user_detail->state ?? '') ?> , 
            <strong>जिला</strong> - <?= h($user->user_detail->district ?? '') ?> , 
            <strong>तहसील/तालुका/प्रखंड</strong> - <?= h($user->user_detail->sub_district ?? '') ?> , 
            <strong>पिन कोड (डाक-कोड)</strong> - <?= h($user->user_detail->pincode ?? '') ?>

          
          </li>
          <li class="list-group-item">
            <strong>पूर्ण डाक पता</strong> - <?= nl2br(h($user->user_detail->address ?? '')) ?>
          
          </li>
          <li class="list-group-item">
            <strong>शिक्षा</strong> - <?= h($user->user_detail->education ?? '') ?> , 
            <strong>रोज़गार/व्यवसाय</strong> - <?= h($user->user_detail->employment ?? '') ?>

          
          </li>
          <li class="list-group-item">
            <strong>व्यक्तित्व के बारे में</strong> - <?= nl2br(h($user->user_detail->aboutme ?? '')) ?>
          </li>
          
        </ul>
        
      </div>
    </div>
  </div>
  
</div>


        
<div class="card-header mt-3">
  <h5>परिवार के सदस्य</h5>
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
     
        <?php endif; ?>

<!-- Modal with Add Family Member Form END -->






