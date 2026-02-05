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

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-arrow-left"></i> वापस',['action' => 'members'],['title'=>'वापस','class'=>''])); ?></li>
            <li class="current">Parichay Patra - सदस्य संपादन</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>परिचय पत्र - सदस्य संपादन</h2>
        
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">

             
 	
 	            <?php echo $this->Form->create($user,['id'=>'registerform','class'=>'needs-validation', 'name'=>'registerform', 'novalidate'=>'novalidate']);?>

              
                <div class="row">

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परिवार प्रमुख का नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">
                        परिवार प्रमुख का नाम.
                      </div>

                    </div>
                  </div>

                  <div class="col-md-4 form-group">   

                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('username',['type'=>"email",'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control', 'placeholder'=>"ई-मेल*",'escape' => false,'label'=>false,'required'=>true]);?>
                      <div class="invalid-feedback">
                        ई-मेल.
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">
                        मोबाईल नंबर.
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row mt-3">

                  

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>                      

                      <?php echo $this->Form->input('user_detail.gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>' -- आप कौन हैं -- ','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"आप कौन हैं",'required'=>true));  ?>
                      <div class="invalid-feedback">
                        आप कौन हैं.
                      </div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">            
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php 
                      $dob = $user->user_detail->dob; //echo $dob;
                      echo $this->Form->control('user_detail.dob', ['type' => 'date', 'class' => 'form-control', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true, 'id'=>"user_dateofbirth", 'value'=>$dob]);
                      //echo $this->Form->input('user_detail.dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"user_dateofbirth"]);?>
                      <div class="invalid-feedback">जन्म तिथि.</div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <?php echo $this->Form->input('user_detail.age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age" ]);?>
                        <div class="invalid-feedback">आयु.</div>
                      </div>   
                    
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                      <?php echo $this->Form->input('user_detail.blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"blood_group"));  ?>
                      <div class="invalid-feedback"> रक्त समूह. </div>

                    </div>    
                  
                  </div>


                </div>
                  
                

                <div class="row mt-3">
                 
                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
                      <?php 
                      echo $this->Form->input('user_detail.gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','id'=>'Gotra','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"गोत्र",'required'=>true));
                      ?>
                      <div class="invalid-feedback">गोत्र.</div>
                    </div>
                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
                      <?php 
                      $upjati = $user->user_detail->gotra;
                      echo $this->Form->input('user_detail.upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$upjatisHindi[$upjati],'empty'=>' -- उपजाती चुनें* -- ','id'=>'upjati','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"उपजाती",'required'=>true));
                      ?>
                      <div class="invalid-feedback">उपजाती</div>

                    </div>

                  </div>

                  <div class="col-md-4 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>     
                      <?php echo $this->Form->input('user_detail.marwad_gaon',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"राजस्थान  का  मूल गाव*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">राजस्थान  का  मूल गाव </div>

                    </div>

                  </div>

                  

                </div>

                <div class="row mt-3">
                  <h5>पूर्ण डाक पता </h5>
                </div>
                
                <div class="row">

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>true));  ?>                     
                      <div class="invalid-feedback">राज्य</div>

                    </div>

                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      
                      <?php echo $this->Form->input('user_detail.district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जिला*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">जिला</div>
                    </div>
                  </div>

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.sub_district',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"तहसील / तालुका / प्रखंड",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">तहसील / तालुका / प्रखंड</div>

                    </div>

                  </div>

                 

                  <div class="col-md-3 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.pincode',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पिन कोड (डाक-कोड)*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">पिन कोड (डाक-कोड) </div>

                    </div>

                  </div>
                  


                </div>

                <div class="row mt-3">
                  

                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>                      

                      <?php echo $this->Form->input('user_detail.address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूर्ण डाक पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100]);?>
                      <div class="invalid-feedback">पूर्ण डाक पता</div>

                    </div>

                  </div>


                </div>

                <div class="row mt-3">
          
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('user_detail.education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"education"]);?>
                      <div class="invalid-feedback">शिक्षा.</div>

                    </div>
                  </div>
                
              
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <?php echo $this->Form->input('user_detail.employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"employment" ]);?>
                      <div class="invalid-feedback">रोज़गार / व्यवसाय विवरण.</div>

                    </div>
                  </div>
                
                </div>

                <div class="row mt-3">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                    <?php echo $this->Form->input('user_detail.aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"aboutme", 'style'=>"min-height: 80px !important;"]);?>
                  
                  </div>          
                </div>

                <div class="row mt-3">
                  
                  
                  <div class="text-center">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('Clear All','javascript:void(0);',['title'=>'Clear All Parichay','class'=>'btn btn-lg btn-primary btn-info btn-float', 'onclick'=>"confirmClearAll();"])); ?> &nbsp; &nbsp;
                    <?php echo $this->Form->button(__('Save'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

                <!-- </form> -->
                <?php echo $this->Form->end(); ?>

                <div class="row mt-3"> 
                       
                  <div class="d-flex">
                      <div class="ms-auto">
                        <a href="javascript:void(0);" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#addFamilyMemberModal">+ परिवार के सदस्य जोड़ें</a>
                      </div>
                    </div>
                </div>

                <div class="row mt-3">

                  <div class="col-md-12">
                    <h5>परिवार के सदस्य </h5>
                    
                    <div class="table-responsive">
                      <table class="table table-bordered" id="memberTable">
                        <thead class="table-light">
                          <tr>
                            <th width="10%">परिवार प्रमुख से संबंध</th>
                            <th width="30%">नाम एवं अन्य जानकारी</th>
                            <th width="10%">वैवाहिक स्थिति</th>
                            <th width="40%">वैवाहिक विवरण</th>
                            <th width="10%">क्रियाएँ</th>
                          </tr>
                        </thead>
                        <tbody id="memberTableBody">
                          <!-- Rows will be added here -->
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

      </div>
</section><!-- /Contact Section -->


<!-- Modal with Add Family Member Form STARTS -->
<div class="modal fade" id="addFamilyMemberModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content needs-validation" name="addfamilyform" id="addfamilyform" novalidate>
    <?php //echo $this->Form->create(null,['url' => ['action' => 'addFamilyMember'],'type'=>'file','id'=>'addfamilyform','class'=>'modal-content needs-validation', 'name'=>'addfamilyform','novalidate'=>'novalidate']);?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">परिवार के सदस्य जोड़ें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_full_name"]);?>
              <div class="invalid-feedback">
                पूरा नाम.
              </div>

            </div>
          
        </div>

        

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>'आप कौन हैं','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"आप कौन हैं",'required'=>true, 'id'=>"fm_gender"));  ?>
                <div class="invalid-feedback"> आप कौन हैं. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_age" ]);?>
                <div class="invalid-feedback">आयु.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php 
                echo $this->Form->control('dob', ['type' => 'date', 'class' => 'form-control  input-s', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true]);
                //echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth"]);?>
                <div class="invalid-feedback">जन्म तिथि.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"fm_blood_group"));  ?>
                  <div class="invalid-feedback"> रक्त समूह. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उच्च शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_education"]);?>
              <div class="invalid-feedback">उच्च शिक्षा.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_employment" ]);?>
              <div class="invalid-feedback">रोज़गार / व्यवसाय विवरण.</div>

            </div>
          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="copyAddress" onchange="copyMainAddress();">
                <label class="form-check-label" for="copyAddress">Same as Main Address</label>
              </div>
            </div>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_present_address"]);?>
              <div class="invalid-feedback"> वर्तमान पता.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"fm_aboutme"]);?>
             
            </div>          
        </div>


        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
             
              <?php echo $this->Form->input('reletion_with_family_head', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$reletionHindi,'empty'=>' -- परिवार प्रमुख से संबंध चुनें * -- ', 'data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"परिवार मुखिया से संबंध",'required'=>true, 'id'=>"fm_reletion_with_family_head"));  ?>     
              <div class="invalid-feedback">परिवार प्रमुख से संबंध.</div> 
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$marital_statuses,'empty'=>' -- वैवाहिक स्थिति * -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"वैवाहिक स्थिति",'required'=>true, 'id'=>"fm_marital_status", 'onchange'=>"toggleDivIfMarried();"));  ?>
              <div class="invalid-feedback">वैवाहिक स्थिति.</div>
            </div>
        </div>

        <div class="row mb-3" id="latePatiPatniDiv" style="display:none;">

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('late_husband_wife',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"स्वर्गवासी पती/पत्नी का नाम दर्ज करें",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"स्वर्गवासी पती/पत्नी का नाम", 'id'=>"fm_late_husband_wife"]);?>
            </div>

            <hr class="mt-3" />
        </div>

        <div class="row mb-3" id="ifMarried" style="display:none;">

            <h6 class="mb-3"> <b> अगर विवाहित हैं, तो वैवाहिक विवरण दर्ज करें</b></h6>

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('marital_full_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_name"]);?>
            </div>

            <div class="input-group mt-3">
                <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                <?php echo $this->Form->input('marital_full_address',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"ससुराल/मायका पूर्ण डाक पता.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_address"]);?>
              
            </div>

           <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
              <?php echo $this->Form->input('marital_gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"गोत्र",'required'=>false,'id'=>'fm_marital_gotra'));?>
            </div> 
            
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
              <?php echo $this->Form->input('marital_upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>[],'empty'=>' -- उपजाती चुनें* -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"उपजाती",'required'=>false,'id'=>'fm_marital_upjati')); ?>
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_city',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"नगर / शहर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_city"]);?>
              
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>false, 'id'=>"fm_marital_state"));  ?>   
            </div>
             
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_mobile"]);?>
              
            </div>

            <hr class="mt-3" />
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal with Add Family Member Form END -->

<!-- Edit Family Member Modals START -->
<?php foreach ($user->family_members as $fm): ?>
<div class="modal fade" id="editFMModal-<?= (int)$fm->id ?>" tabindex="-1" aria-labelledby="editFMLabel-<?= (int)$fm->id ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <?= $this->Form->create(null, ['url' => ['action' => 'updateFamilyMember', $user->id, $fm->id], 'class' => 'modal-content']) ?>
      <div class="modal-header">
        <h5 class="modal-title" id="editFMLabel-<?= (int)$fm->id ?>">परिवार सदस्य संपादित करें</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_full_name", 'value' => $fm->full_name]);?>
              <div class="invalid-feedback">
                पूरा नाम.
              </div>

            </div>
          
        </div>

        

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>'आप कौन हैं','id'=>'Gender','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"आप कौन हैं",'required'=>true, 'id'=>"fm_gender", 'value' => $fm->gender));  ?>
                <div class="invalid-feedback"> आप कौन हैं. </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_age", 'value' => $fm->age ]);?>
                <div class="invalid-feedback">आयु.</div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php 
                echo $this->Form->control('dob', ['type' => 'date', 'class' => 'form-control', 'escape' => false,'label'=>false, 'value' => $fm->dob?->format('Y-m-d')]);
                //echo $this->Form->input('dob',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth", 'value' => $fm->dob]);?>
                <div class="invalid-feedback">जन्म तिथि.</div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"Blood Group",'required'=>true, 'id'=>"fm_blood_group", 'value' => $fm->blood_group));  ?>
                  <div class="invalid-feedback"> रक्त समूह. </div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उच्च शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_education", 'value' => $fm->education]);?>
              <div class="invalid-feedback">उच्च शिक्षा.</div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_employment", 'value' => $fm->employment ]);?>
              <div class="invalid-feedback">रोज़गार / व्यवसाय विवरण.</div>

            </div>
          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="copyAddress" onchange="copyMainAddress();">
                <label class="form-check-label" for="copyAddress">Same as Main Address</label>
              </div>
            </div>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"fm_present_address", 'value' => $fm->present_address]);?>
              <div class="invalid-feedback"> वर्तमान पता.</div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"fm_aboutme", 'value' => $fm->aboutme]);?>
             
            </div>          
        </div>


        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
             
              <?php echo $this->Form->input('reletion_with_family_head', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$reletionHindi,'empty'=>' -- परिवार प्रमुख से संबंध चुनें * -- ', 'data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"परिवार मुखिया से संबंध",'required'=>true, 'id'=>"fm_reletion_with_family_head", 'value' => $fm->reletion_with_family_head));  ?>     
              <div class="invalid-feedback">परिवार प्रमुख से संबंध.</div> 
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$marital_statuses,'empty'=>' -- वैवाहिक स्थिति * -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"वैवाहिक स्थिति",'required'=>true, 'id'=>"fm_marital_status", 'onchange'=>"toggleDivIfMarried();", 'value' => $fm->marital_status));  ?>
              <div class="invalid-feedback">वैवाहिक स्थिति.</div>
            </div>
        </div>

        <div class="row mb-3" id="latePatiPatniDiv" style="display:none;">

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('late_husband_wife',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"स्वर्गवासी पती/पत्नी का नाम दर्ज करें",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"स्वर्गवासी पती/पत्नी का नाम", 'id'=>"fm_late_husband_wife", 'value' => $fm->late_husband_wife]);?>
            </div>

            <hr class="mt-3" />
        </div>

        <div class="row mb-3" id="ifMarried" style="display:none;">

            <h6 class="mb-3"> <b> अगर विवाहित हैं, तो वैवाहिक विवरण दर्ज करें</b></h6>

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('marital_full_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_name", 'value' => $fm->marital_full_name]);?>
            </div>

            <div class="input-group mt-3">
                <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                <?php echo $this->Form->input('marital_full_address',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"ससुराल/मायका पूर्ण डाक पता.",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Yourself ?", 'id'=>"fm_marital_full_address", 'value' => $fm->marital_full_address]);?>
              
            </div>

           <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
              <?php echo $this->Form->input('marital_gotra', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gotraHindi,'empty'=>' -- गोत्र चुनें* -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"गोत्र",'required'=>false,'id'=>'fm_marital_gotra', 'value' => $fm->marital_gotra));?>
            </div> 
            
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
              <?php echo $this->Form->input('marital_upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>[],'empty'=>' -- उपजाती चुनें* -- ','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"उपजाती",'required'=>false,'id'=>'fm_marital_upjati', 'value' => $fm->marital_upjati)); ?>
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_city',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"नगर / शहर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_city", 'value' => $fm->marital_city]);?>
              
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State','data-toggle'=>"tooltip", 'data-placement'=>"top", 'title'=>"राज्य",'required'=>false, 'id'=>"fm_marital_state", 'value' => $fm->marital_state));  ?>   
            </div>
             
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"fm_marital_mobile", 'value' => $fm->marital_mobile]);?>
              
            </div>

            <hr class="mt-3" />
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

<!-- Edit Family Member Modals START -->




<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">
const upjatis = <?php echo json_encode($upjatisHindi);?>;
const marital_titles = <?php echo json_encode($marital_titles);?>;
</script>

<?php echo $this->Html->script('/js/parichaypatra-edit.js'); ?>




