<?php 
use Cake\Core\Configure;

$session = $this->getRequest()->getSession();
$userData = $session->read('UserScholarshipData'); 
//print_r($userData); exit;


?>

<style>
  .file-item { display: flex; justify-content: space-between; align-items: center; }
  .file-name { word-break: break-word; }
  .remove-btn { cursor: pointer; color: red; }
</style>

<!-- Page Title -->
    <div class="page-title">
      
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>''])); ?></li>
            <li class="current">स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</li>
            
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>स्कॉलरशिप आवेदन फॉर्म - ऑनलाइन पंजीकरण</h2>
        <h3> दस्तावेज़ों की सूची (List of Required Documents - Upload or Attach)</h3>
        <div><?php echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?></div>
        
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-6">
             <?php //echo htmlspecialchars_decode($this->Flash->render() ?? ''); ?> 
          </div>
        </div> -->

        <div class="row">
          <div class="col-lg-12">
            
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">
 	
 	            <?php echo $this->Form->create($scholarship,[ 'id'=>'documentsform','class'=>'needs-validation', 'name'=>'documentsform', 'novalidate'=>'novalidate',  'enctype'=>"multipart/form-data"]);?>
              
                <div class="row">
                  <div class="col-md-12 form-group">
                    <ul style="list-style: none;">
                      <li>☑ पासपोर्ट साइज फोटो, ☑ आधार कार्ड की कॉपी, ☑ मार्कशीट्स (10वीं/12वीं/UG/PG), ☑ आय प्रमाण पत्र, ☑ जाति प्रमाण पत्र (यदि लागू हो)</li>
                      <li>☑ बैंक पासबुक की कॉपी, ☑ निवास प्रमाण पत्र, ☑ स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट</li>
                      <li>☑ आपका हस्ताक्षर, पिता / माता का हस्ताक्षर, स्कूल / कॉलेज प्राचार्य का हस्ताक्षर, सिफारिशकर्ता 1 का हस्ताक्षर, सिफारिशकर्ता 2 का हस्ताक्षर, </li>
                      <li>☑ कोई अन्य प्रासंगिक दस्तावेज़</li>
                    </ul>
                  </div>
                  
                  

                  
                </div>

                <div class="row mt-3">

                  <div class="col-md-6">
                      <label for="formFileSm" class="form-label">पासपोर्ट साइज फोटो</label>
                      <input class="form-control form-control-sm" name="documents[]" id="passportphoyo" required="true", type="file">
                      <div class="invalid-feedback">
                        पासपोर्ट साइज फोटो
                      </div>
                  </div>

                  <div class="col-md-6">  
                      <label for="formFileSm" class="form-label">आधार कार्ड की कॉपी</label>
                      <input class="form-control form-control-sm" name="documents[]"id="aadharcard" type="file" required="true">
                      <div class="invalid-feedback">
                        आधार कार्ड की कॉपी
                      </div>
                  </div>
                </div>

                <div class="row mt-3">

                  <div class="col-md-6">
                    <label for="formFileSm" class="form-label">मार्कशीट्स (10वीं/12वीं/UG/PG)</label>
                    <input class="form-control form-control-sm" name="documents[]"id="marksheets" type="file" required="true">
                    <div class="invalid-feedback">
                      मार्कशीट्स (10वीं/12वीं/UG/PG)
                    </div>
                  </div>

                  <div class="col-md-6">  
                    <label for="formFileSm" class="form-label"> बैंक पासबुक की कॉपी</label>
                    <input class="form-control form-control-sm" name="documents[]"id="bankpassbook" type="file" required="true">
                    <div class="invalid-feedback">
                      बैंक पासबुक की कॉपी
                    </div>
                  </div>


                </div>

                <div class="row mt-3">

                  <div class="col-md-6">
                     <label for="formFileSm" class="form-label">स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट</label>
                    <input class="form-control form-control-sm" name="documents[]"id="bonafiedcertificate" type="file" >
                    <!--<div class="invalid-feedback">
                      स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट
                    </div> -->
                  </div>

                  <div class="col-md-6">
                    <label for="formFileSm" class="form-label">आपका हस्ताक्षर</label>
                    <input class="form-control form-control-sm" name="documents[]"id="studentsignature" type="file" >
                    <!--<div class="invalid-feedback">
                      आपका हस्ताक्षर
                    </div> -->
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-6">
                    <label for="formFileSm" class="form-label">पिता / माता का हस्ताक्षर</label>
                    <input class="form-control form-control-sm" name="documents[]"id="parentssignature" type="file">
                    <!--<div class="invalid-feedback">
                      पिता / माता का हस्ताक्षर
                    </div> -->

                  </div>

                  <div class="col-md-6">
                    <label for="formFileSm" class="form-label">स्कूल / कॉलेज प्राचार्य का हस्ताक्षर</label>
                    <input class="form-control form-control-sm" name="documents[]"id="schoolcollegesignature" type="file"> 
                    <!-- <div class="invalid-feedback">
                      स्कूल / कॉलेज प्राचार्य का हस्ताक्षर
                    </div> -->
                  </div>

                </div>

                <div class="row mt-3">

                  <div class="col-md-6">
                    <label for="formFileSm" class="form-label">सिफारिशकर्ता 1 का हस्ताक्षर</label>
                    <input class="form-control form-control-sm" name="documents[]"id="recommendedby1ignature" type="file">
                    <!-- <div class="invalid-feedback">
                      सिफारिशकर्ता 1 का हस्ताक्षर
                    </div> -->
                  </div>

                  <div class="col-md-6">  
                    <label for="formFileSm" class="form-label">सिफारिशकर्ता 2 का हस्ताक्षर</label>
                    <input class="form-control form-control-sm" name="documents[]"id="recommendedby2ignature" type="file">  
                    <!-- <div class="invalid-feedback">
                      सिफारिशकर्ता 2 का हस्ताक्षर
                    </div> -->
                  </div>

                </div>
                
                

                <div class="row mt-3">

                  <div>
                    <h3>🔍 महत्वपूर्ण सलाह (Important Tips)</h3>
                    <p>सभी विवरण ध्यान से भरें – गलती से आवेदन रद्द हो सकता है। दस्तावेज़ स्कैन करते समय स्पष्टता का ध्यान रखें। फॉर्म भरने की अंतिम तिथि से पहले आवेदन करें। रजिस्ट्रेशन नंबर या आवेदन संख्या सुरक्षित रखें। </p>
                  </div>


                  <h3>घोषणा (Declaration)</h3>

                  <div class="input-group">
                    <div class="form-check mb-3">
                      <input name="declaration" class="form-check-input" type="checkbox" id="declaration" required="true">
                      <label class="form-check-label" for="copyAddress">मैं सत्यापित करता/करती हूँ कि इस फॉर्म में दी गई जानकारी मेरी जानकारी के अनुसार सही है। अगर कोई भी जानकारी गलत पाई जाती है, तो मेरी छात्रवृत्ति रद्द की जा सकती है।</label>

                      <div id="file-error" class="invalid-feedback d-none">
  Please upload at least one file.
</div>

                    </div>
                  </div>

                  

                  
                         
                </div>


                <div class="row mt-3">               
                  

                  <div class="text-center">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Back To Application','/scholarships/apply',['title'=>'Back To Application','class'=>'btn btn-lg btn-primary btn-info btn-float',])); ?> &nbsp; &nbsp;
                    <?php echo $this->Form->button(__('सबमिट करें'),['class'=>'btn btn-login btn-danger btn-float']); ?>
                  </div>

                </div>

              <!-- </form> -->
              <?php echo $this->Form->end(); ?>
            </div>
          </div>

        </div>

      </div>
</section><!-- /Contact Section -->

<!-- FilePond – Best Modern Plugin START -->
<!-- CSS -->
<link href="https://unpkg.com/filepond/dist/filepond.min.css" rel="stylesheet">
<!-- JS -->
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
<!-- FilePond – Best Modern Plugin END -->


<!-- SweetAlert2 START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert2 END -->

<!-- Datepicker START -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Datepicker END -->

<script type="text/javascript">
//const upjatis = <?php //echo json_encode($upjatisHindi);?>;
//const marital_titles = <?php //echo json_encode($marital_titles);?>;

</script>

<?php echo $this->Html->script('/js/documents.js'); ?>




