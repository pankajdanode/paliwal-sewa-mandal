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

<?php echo $this->Form->create($user, ['id' => 'ajaxForm', 'url' => ['action' => 'editmodal']]); ?>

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

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->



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

<?php //echo $this->Html->script('/js/parichaypatra-edit.js'); ?>




