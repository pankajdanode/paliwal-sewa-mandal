<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$scholarshipData = $session->read('Scholarship'); //print_r($scholarshipData); //exit;
if(isset($scholarshipData['Educations']) && !empty($scholarshipData['Educations'])){
  $educations = $scholarshipData['Educations']; //print_r($educations); //exit;  
}

$education_level = Configure::read('education_level');
$study_mode = Configure::read('study_mode');
$semester = Configure::read('semester');


?>
<!-- Modal with Add Family Member Form STARTS -->

<?php echo $this->Form->create($scholarship, ['id'=>'educationsForm', 'name'=>'educationsForm', 'data-validation' => 'scholarship-educations']); ?>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>              
              <?php echo $this->Form->input('education_level', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$education_level,'empty'=>' -- शिक्षा स्तर (Class / Course) -- ','id'=>'education_level','required'=>true, 'value'=>$educations[$id]['education_level'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"शिक्षा स्तर (Class / Course)"));  ?>

              <div class="invalid-feedback"></div>
            </div>          
        </div>             

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('course_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परीक्षा का नाम(Course Name)",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परीक्षा का नाम(Course Name)", 'id'=>"course_name", 'value'=>$educations[$id]['course_name'] ?? '']);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3 g-2">   
          
          <div class="col-md-6 form-group">       
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              
              <?php echo $this->Form->input('study_mode', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$study_mode,'empty'=>' -- अध्ययन पद्धति (Study Mode) चुने -- ','id'=>'study_mode','required'=>true, 'value'=>$educations[$id]['study_mode'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"अध्ययन पद्धति(Study Mode)"));  ?>
              <div class="invalid-feedback"></div>
            </div>    
          </div>      
           
          <div class="col-md-6 form-group">      
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('pasing_year',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"उत्तीर्ण वर्ष (Pasing Year)",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"उत्तीर्ण वर्ष (Pasing Year)", 'id'=>"pasing_year", 'value'=>$educations[$id]['pasing_year'] ?? '']);?>
              <div class="invalid-feedback"></div>
            </div>       
          </div>   
        </div>

        <div class="row mb-3 g-2">  
          <div class="col-md-6 form-group">        
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('semester', array('type'=>'select', 'label'=>false, 'div' => false,'class'=>'form-control select','options'=>$semester,'empty'=>' -- सेमेस्टर (Semester) चुने -- ','id'=>'semester','required'=>false, 'value'=>$educations[$id]['semester'] ?? '', 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"सेमेस्टर (Semester) चुने"));  ?>
              
            </div>    
          </div>      
        
          <div class="col-md-6 form-group">       
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('marks_percentage',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"परीक्षा में प्राप्त अंक (% / CGPA)",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"परीक्षा में प्राप्त अंक (% / CGPA)", 'id'=>"marks_percentage", 'value'=>$educations[$id]['marks_percentage'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>  
          </div>        
        </div>

        <div class="row mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>              
              <?php echo $this->Form->input('board_university_name',['type'=>'textarea','templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm','rows'=>2, 'placeholder'=>"बोर्ड / विश्वविद्यालय का नाम",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"बोर्ड / विश्वविद्यालय का नाम", 'id'=>"board_university_name", 'value'=>$educations[$id]['board_university_name'] ?? '']);?> 
              <div class="invalid-feedback"></div>            
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('school_college_name',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का नाम (School/College Name): ",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का नाम", 'id'=>"school_college_name", 'value'=>$educations[$id]['school_college_name'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

        <div class="row mb-3">          
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <?php echo $this->Form->input('school_college_address',['templates' => ['inputContainer' => '{{content}}'], 'class'=>'form-control input-sm', 'placeholder'=>"स्कूल/कॉलेज का पता (Institution Address): ",'escape' => false,'label'=>false,'required'=>true, 'data-bs-toggle'=>"tooltip", 'data-bs-placement'=>"top", 'title'=>"स्कूल/कॉलेज का पता", 'id'=>"school_college_address", 'value'=>$educations[$id]['school_college_address'] ?? '' ]);?>
              <div class="invalid-feedback"></div>
            </div>          
        </div>

          

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">रद्द करें</button>
        <button type="submit" class="btn btn-primary">सबमिट करें</button>
      </div>

<?php echo $this->Form->end(); ?>

<!-- Modal with Add Family Member Form END -->
