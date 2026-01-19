
<?php 
use Cake\Core\Configure;
//print_r($scholarship); exit;
$dobUser = $scholarship->date_of_birth ? $scholarship->date_of_birth->format('l, d F Y') : '';
?>

 <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="1000" style="margin: auto;" class="email-container">
            
           
            <!-- 1 Column Text : BEGIN -->
            <tr>
                <td bgcolor="#ffffff" style="padding: 30px 20px 30px 10px;; font-family: verdana; font-size: 14px; line-height: 20px; color: #555555;">
                    
                <p style="color:#3482ad; font-size:19px;">प्रिय <?php echo ucfirst(trim($scholarship->student_name)); ?> जी,</p>
                
                <p>हम आपका <b>स्कॉलरशिप आवेदन फॉर्म (Scholarship Application Form)</b> जमा करने के लिए धन्यवाद करते हैं। आपकी जानकारी सफलतापूर्वक प्राप्त हो गई है और समीक्षा प्रक्रिया में है । </p>

                <p>आपका सदस्य पहचान क्रमांक <strong><?php echo ucfirst(trim($scholarship->unique_id)); ?> </strong> है । कृपया इसे संभालकर रखें । </p>

                <p>यदि किसी अतिरिक्त जानकारी या स्पष्टता की आवश्यकता होगी, तो हमारी टीम आपके द्वारा दिए गए संपर्क विवरणों पर आपसे संपर्क करेगी । </p>
                <p>यदि आपके कोई प्रश्न हैं या आप अपनी जानकारी को अपडेट करना चाहते हैं, तो कृपया हमसे [संपर्क ईमेल या फ़ोन नंबर] पर संपर्क करें । </p>

                <p>आपकी सक्रिय भागीदारी और सहयोग के लिए एक बार फिर धन्यवाद । </p>

                <p>आपके द्वारा भेजी गई जानकारी नीचे दी गई है:</p>

                <h3>आवेदक की व्यक्तिगत जानकारी(Personal Details) : </h3>

                <ul>
                    <li><strong>सदस्य पहचान क्रमांक : </strong><?php echo ucfirst(trim($scholarship->unique_id)); ?></li>
                    <li><strong>पूरा नाम (Full Name) : </strong> <?php echo ucfirst(trim((string)$scholarship->student_name)); ?></li>
                    <li>
                        <strong>पिता / माता का नाम : </strong> <?php echo ucfirst(trim((string)$scholarship->parents_name)); ?>
                    </li>
                    <li>
                        <strong>आयु : </strong> <?php echo ucfirst(trim($scholarship->age)); ?>, 
                        <strong>जन्म तिथि : </strong> <?php echo ucfirst(trim($dobUser)); ?>
                    </li>
                    <li>
                        <strong>लिंग : </strong> <?php echo ucfirst(trim($scholarship->gender)); ?>,
                        <strong>रक्त समूह : </strong> <?php echo ucfirst(trim($scholarship->blood_group)); ?>
                    </li>
                    <li>
                        <strong>गोत्र : </strong> <?php echo ucfirst(trim($scholarship->gotra)); ?>,
                        <strong>उपजाती : </strong> <?php echo ucfirst(trim($scholarship->upjati)); ?>, 
                    </li>
                    <li>
                        <strong>राजस्थान  का  मूल गाव : </strong> <?php echo ucfirst(trim($scholarship->marwad_gaon)); ?>,
                        
                    </li>                    
                </ul>

                <h3>संपर्क विवरण (Contact Details) </h3>

                <ul>
                    <li><strong>पूरा पता (Full Address): : </strong><?php echo ucfirst(trim($scholarship->student_address)); ?></li>
                    <li><strong>ई-मेल : </strong> <?php echo ucfirst(trim($scholarship->email)); ?></li>
                    <li>
                        <strong>मोबाईल नंबर : </strong> <?php echo ucfirst(trim($scholarship->mobile)); ?>
                    </li>                                      
                </ul>

                <h3>शैक्षणिक विवरण (Educational Details) : </h3>

                <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">क्र.सं.</th>
                        <th width="10%">शिक्षा स्तर</th>
						<th width="15%">परीक्षा का नाम</th> 
                        <th width="10%">अध्ययन पद्धति</th>
						<th width="10%">उत्तीर्ण वर्ष</th>
                        <th width="10%">सेमेस्टर</th>						
						<th width="10%">प्राप्त अंक(%)</th>
						<th width="30%">बोर्ड/विश्वविद्यालय, स्कूल/कॉलेज का नाम पता</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    foreach($scholarship->scholarship_educations as $education){                         
                    ?>
                    <tr>
                        <td valign="top"><?php echo $i; ?></td>
                        <td valign="top"><?php echo trim($education->education_level); ?></td>
                        <td valign="top"><?php echo trim($education->course_name); ?></td>
                        <td valign="top"><?php echo trim($education->study_mode); ?></td>
                        <td valign="top"><?php echo trim($education->pasing_year); ?></td>
                        <td valign="top"><?php echo trim($education->semester); ?></td>
                        <td valign="top"><?php echo trim($education->marks_percentage); ?>%</td>
                        <td valign="top">
                            <?php echo trim($education->board_university_name); ?>,<br>
                            <?php echo trim($education->school_college_name); ?>,<br>
                            <?php echo trim($education->school_college_address); ?>

                        </td>                     
                                        
                    </tr>
                    <?php $i++;}?>
                </tbody>
                </table>
                

                <h3>परिवारिक विवरण (Family Details) : </h3>

                <ul>
                    <li><strong>पिता / माता का पेशा : </strong><?php echo ucfirst(trim($scholarship->income_source)); ?></li>
                    <li><strong>वार्षिक पारिवारिक आय : </strong> <?php echo ucfirst(trim($scholarship->annual_income)); ?></li>
                    <li>
                        <strong>परिवार के अन्य व्यक्तीयो कि आय : </strong> <?php echo ucfirst(trim($scholarship->other_family_members_income)); ?>
                    </li>
                                     
                </ul>

                <h3>बैंक विवरण (Bank Details) : </h3>

                <ul>
                    <li><strong>खाता धारक का नाम : </strong><?php echo ucfirst(trim($scholarship->bank_account_name)); ?></li>

                    <li><strong>बैंक का नाम : </strong> <?php echo ucfirst(trim($scholarship->bank_name)); ?></li>
                    <li>
                        <strong>खाता संख्या: </strong> <?php echo ucfirst(trim($scholarship->bank_ifsc_code)); ?>
                    </li>
                    <li>
                        <strong>IFSC कोड : </strong> <?php echo ucfirst(trim($scholarship->bank_ifsc_code)); ?>
                    </li>
                    <li>
                        <strong>शाखा का नाम, पता : </strong> <?php echo ucfirst(trim($scholarship->bank_branch_address)); ?>
                    </li>                   
                                      
                </ul>

                <h3>सिफारिशकर्ता विवरण (Recommended By Details) : </h3>

                <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">क्र.सं.</th>
                        <th width="30%">सिफारिशकर्ता का नाम</th>
						<th width="15%">सिफारिशकर्ता का मोबाईल नंबर</th> 						
						<th width="15%">सिफारिशकर्ता का ई-मेल</th> 
						<th width="35%">सिफारिशकर्ता का पता	</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    foreach($scholarship->scholarship_recommendations as $recommendation){                         
                    ?>
                    <tr>
                        <td valign="top"><?php echo $i; ?></td>
                        <td valign="top"><?php echo trim($recommendation->name); ?></td>
                        <td valign="top"><?php echo trim($recommendation->mobile_number); ?></td> 
                        <td valign="top"><?php echo trim($recommendation->email); ?></td>
                        <td valign="top"><?php echo trim($recommendation->address); ?></td>                       
                                        
                    </tr>
                    <?php $i++;}?>
                </tbody>
                </table>

                <h3>दस्तावेज़ों की सूची (List of Uploaded or Attached Documents):</h3>
                <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10%">क्र.सं.</th>
                        <th width="60%">मूल फ़ाइल</th>
		 				<th width="30%">मूल फ़ाइल नाम</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    foreach($scholarship->scholarship_documents as $document){   
                        $publicUrl = trim($document->public_url);                                    
                    ?>
                    <tr>
                        <td valign="top"><?php echo $i; ?></td>
                        <td valign="top">
                           <!-- <img src="<?php //echo $publicUrl; ?>" height="100px" width=""> -->
                           <a href="<?php echo trim($publicUrl); ?>" target="_blank">
                            <?php 
                            $ext = strtolower(pathinfo($publicUrl, PATHINFO_EXTENSION));
                            
				            if ($ext === 'pdf') {
                                echo $document->original_file_name;
                            }else{
                            ?>
                                <img src="<?php echo trim($document->public_url); ?>" height="100px" width="">
                            <?php }?>
                            </a>
                                                     
                        </td>
                        <td valign="top">
                            <a href="<?php echo $publicUrl; ?>" target="_blank">
                                <?php echo trim($document->original_file_name);?> 
                            </a>
                        </td>                        
                                        
                    </tr>
                    <?php $i++;}?>
                </tbody>
                </table>
           
			    
                <br><br>
                <p>
                -------- <br>
                सादर धन्यवाद, <br>
                टीम <?php echo Configure::read('SITENAME');?> <br>
                ईमेल : <?php echo Configure::read('SERVER_ADMIN');?><br>
                फोन : <?php echo Configure::read('ADMIN_CONTACT');?>
                </p>
                
                <br>
                    <!-- Button : Begin -->
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: auto">
                        <tr>
                            <td style="border-radius: 3px; background: #e91e63; text-align: center;" class="button-td">
                                <a href="<?php echo Configure::read('SITEURL');?>" style="background: #e91e63; border: 15px solid #e91e63; font-family: sans-serif; font-size: 13px; line-height: 1.1; text-align: center; text-decoration: none; display: block; border-radius: 3px; font-weight: bold;" class="button-a">
                                    &nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#ffffff;"><?php echo Configure::read('SITENAME');?></span>&nbsp;&nbsp;&nbsp;&nbsp;
                                </a>
                            </td>
                        </tr>
                    </table>
                    <!-- Button : END -->


                </td>
            </tr>
            <!-- 1 Column Text : BEGIN -->

</table>
					
					
					
					
					
				
					
					
					
					
					
					