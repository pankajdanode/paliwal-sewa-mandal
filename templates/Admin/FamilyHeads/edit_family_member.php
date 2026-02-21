<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();

$gender = Configure::read('gender'); //print_r($gender); exit;
$statesHindi = Configure::read('states'); //print_r($statesHindi); exit;
$gotraHindi = Configure::read('gotras'); //print_r($gotraHindi); exit; upjatis
$upjatisHindi = Configure::read('upjatis'); //print_r($upjatisHindi); //exit;
$reletionHindi = Configure::read('reletions'); //print_r($reletionHindi); exit;
$marital_statuses = Configure::read('marital_statuses'); 
//print_r($marital_statuses); exit; 
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$bloodGroups = Configure::read('blood_groups'); //print_r($bloodGroups); exit;

$dob = !empty($familymember->dob) ? date('Y-m-d', strtotime($familymember->dob)) : null;

$gotra = $familymember->marital_gotra;
$upjati = $familymember->marital_upjati;
$upjatiSelected = [];

// check only gotra exists
if (!empty($gotra) && array_key_exists($gotra, $upjatisHindi)) {
    // get all upjatis of that gotra (for dropdown)
    $upjatiSelected = $upjatisHindi[$gotra];
}

?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($familymember, ['id'=>'addFamilyHeadForm', 'name'=>'addFamilyHeadForm', 'data-validation' => 'family-member']); ?>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('full_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"पूरा नाम*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"full_name", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"पूरा नाम"]);?>
              <div class="invalid-feedback"></div>

            </div>
          
        </div>

        

        <div class="row mb-3">  
            
            <div class="col-sm-6">

              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('gender', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$gender,'empty'=>'आप कौन हैं','id'=>'Gender', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आप कौन हैं",'required'=>true, 'id'=>"gender"));  ?>
                <div class="invalid-feedback"> </div>
              </div> 
            </div>  

            <div class="col-sm-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php echo $this->Form->input('age',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"आयु*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"age", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"आयु" ]);?>
                <div class="invalid-feedback"></div>
              </div>
            </div>

        </div>

        <div class="row mb-3">  

            <div class="col-sm-6">            
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <?php 
                echo $this->Form->input('dob',['type'=>'date', 'templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"जन्म तिथि * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"dateofbirth", 'value'=>$dob, 'max' => date('Y-m-d', strtotime('-1 year')), 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"जन्म तिथि"]);
               ?>
                <div class="invalid-feedback"></div>
              </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>                  

                  <?php echo $this->Form->input('blood_group', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$bloodGroups,'empty'=>'रक्त समूह', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रक्त समूह",'required'=>true, 'id'=>"blood_group"));  ?>
                  <div class="invalid-feedback"></div>

                </div>    
              
            </div>

        </div>       

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('education',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उच्च शिक्षा*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"education", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उच्च शिक्षा"]);?>
              <div class="invalid-feedback"></div>

            </div>
          
        </div>

        <div class="row mb-3">
          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('employment',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"रोज़गार / व्यवसाय विवरण * ",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"employment", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"रोज़गार / व्यवसाय विवरण" ]);?>
              <div class="invalid-feedback"></div>

            </div>
          
        </div>

        <input type="hidden" id='mainAddress' value="<?php echo $familyhead->address;?>">

        <div class="row mb-3">
            <div class="input-group">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="copyAddress" data-change='copyAddress' data-source="#mainAddress" data-target="#present_address">
                <label class="form-check-label" for="copyAddress">Same as Family Head Address</label>
              </div>
            </div>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('present_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"वर्तमान पता*",'escape' => false,'label'=>false,'required'=>true,'maxlength'=>100, 'id'=>"present_address", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वर्तमान पता"]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('aboutme',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"व्यक्तित्व के बारे में ?",'escape' => false,'label'=>false,'required'=>false,'data-placement'=>"top" ,'data-toggle'=>"tooltip",'data-original-title'=>"About Himself / Herself ?", 'id'=>"aboutme", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"व्यक्तित्व के बारे में "]);?>
              <div class="invalid-feedback"></div>
             
            </div>          
        </div>


        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
             
              <?php echo $this->Form->input('reletion_with_family_head', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$reletionHindi,'empty'=>' -- परिवार प्रमुख से संबंध चुनें * -- ', 'data-toggle'=>"tooltip", 'data-placement'=>"top", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परिवार मुखिया से संबंध",'required'=>true, 'id'=>"reletion_with_family_head", 'data-change'=>'relationChange'));  ?>     
              <div class="invalid-feedback"></div> 
            </div>          
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_status', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$marital_statuses,'empty'=>' -- वैवाहिक स्थिति * -- ','data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"वैवाहिक स्थिति",'required'=>true, 'id'=>"marital_status", 'data-change'=>'toggleMarital'));  ?>
              <div class="invalid-feedback"></div>
            </div>
        </div>

        <?php 
        $showlatePatiPatniDiv = ($familymember->marital_status == 'अन्य(विधवा/विधुर)') ? 'display:block;' : 'display:none;';
        $showifMarried = ($familymember->marital_status == 'विवाहित') ? 'display:block;' : 'display:none;'
        ?>

        <div class="row mb-3" id="latePatiPatniDiv" style="<?php echo $showlatePatiPatniDiv;?>">

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('late_husband_wife',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"स्वर्गवासी पती/पत्नी का नाम दर्ज करें",'escape' => false,'label'=>false,'required'=>false, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्वर्गवासी पती/पत्नी का नाम", 'id'=>"late_husband_wife"]);?>
            </div>

            <hr class="mt-3" />
        </div>

        <div class="row mb-3" id="ifMarried" style="<?php echo $showifMarried;?>">

            <h6 class="mb-3"> <b> अगर विवाहित हैं, तो वैवाहिक विवरण दर्ज करें</b></h6>

            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>                
                <?php echo $this->Form->input('marital_full_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>1, 'placeholder'=>"",'escape' => false,'label'=>false,'required'=>false, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",  'title'=>"ससुराल/मायका पूर्ण नाम", 'id'=>"marital_full_name"]);?>
            </div>

            <div class="input-group mt-3">
                <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
                <?php echo $this->Form->input('marital_full_address',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"ससुराल/मायका पूर्ण डाक पता.",'escape' => false,'label'=>false,'required'=>false, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top",'title'=>"ससुराल/मायका पूर्ण डाक पता", 'id'=>"marital_full_address"]);?>
              
            </div>

            <div id="upjati-data" data-source='<?= h(json_encode($upjatisHindi)) ?>'> </div>

           <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-list"></i></span>
                      
              <?php 
              echo $this->Form->control('marital_gotra', [
                  'type' => 'select',
                  'options' => $gotraHindi,
                  'empty' => '-- गोत्र चुनें* --',
                  'id' => 'gotra',
                  'templates' => [
                      'inputContainer' => '{{content}}',
                      'selectContainer' => '{{content}}'
                  ],
                  'data-change' => 'dependentSelect',
                  'data-target' => '#fm_upjati',
                  'data-source' => '#upjati-data',
                  'label'=>false, 'div' => false,'class'=>'form-control select', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"गोत्र",'required'=>false
              ]);
              ?>
            </div> 
            
            <div class="input-group mt-3">
              
              <span class="input-group-text"><i class="bi bi-list"></i></span>   
                      
              <?php echo $this->Form->input('marital_upjati', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$upjatiSelected,'empty'=>' -- उपजाती चुनें* -- ', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उपजाती",'required'=>false,'id'=>'fm_upjati')); ?>
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_city',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"नगर / शहर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"marital_city", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"नगर / शहर"]);?>
              
            </div>

            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_state', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$statesHindi,'empty'=>' -- राज्य चुनें* -- ','id'=>'State', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"राज्य",'required'=>false, 'id'=>"marital_state"));  ?>   
            </div>
             
            <div class="input-group mt-3">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marital_mobile',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"मोबाईल नंबर",'escape' => false,'label'=>false,'required'=>false,'maxlength'=>100, 'id'=>"marital_mobile", 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"मोबाईल नंबर"]);?>
              
            </div>
            
      </div>

      

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
