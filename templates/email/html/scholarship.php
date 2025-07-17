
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
                        <strong>पिता / माता का नाम : </strong> <?php echo ucfirst(trim((string)$scholarship->parents_name)); ?>, 
                        <strong>मोबाईल नंबर : </strong> <?php echo ucfirst(trim($scholarship->mobile)); ?>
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

                <ul>
                    <li><strong>वर्तमान शिक्षा स्तर : </strong><?php echo ucfirst(trim($scholarship->present_school_standard)); ?></li>
                    <li><strong>पिछली परीक्षा का नाम : </strong> <?php echo ucfirst(trim($scholarship->last_exam_details)); ?></li>
                    <li>
                        <strong>पिछली परीक्षा में प्राप्त अंक : </strong> <?php echo ucfirst(trim($scholarship->last_exam_marks_percentage)); ?> 
                        
                    </li>
                    <li>
                        <strong>बोर्ड / विश्वविद्यालय का नाम : </strong> <?php echo ucfirst(trim($scholarship->preset_board_university_name)); ?> 
                       
                    </li>
                    <li>
                        <strong>स्कूल/कॉलेज का नाम : </strong> <?php echo ucfirst(trim($scholarship->present_school_college_name)); ?>
                    </li>
                    <li>
                        <strong>स्कूल/कॉलेज का पता : </strong> <?php echo ucfirst(trim($scholarship->preset_school_college_address)); ?> 
                    </li>                                   
                </ul>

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

                <ul>
                    <li><strong>सिफारिशकर्ता 1 का नाम : </strong><?php echo ucfirst(trim($scholarship->recommend_1_name)); ?>, <strong>सिफारिशकर्ता 1 का पता : </strong> <?php echo ucfirst(trim($scholarship->recommend_1_address)); ?></li>
                    <li>
                        <strong>सिफारिशकर्ता 2 का नाम : </strong> <?php echo ucfirst(trim($scholarship->recommend_2_name)); ?>,<strong>सिफारिशकर्ता 2 का पता : </strong> <?php echo ucfirst(trim($scholarship->recommend_2_address)); ?>
                    </li>
                                     
                </ul>

                <h3>दस्तावेज़ों की सूची (List of Uploaded or Attached Documents):</h3>
                <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10%">क्र.सं.</th>
                        <th width="40%">मूल फ़ाइल नाम</th>
                        <th width="10%">फ़ाइल प्रकार</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i=1;
                    foreach($documents as $document){                         
                    ?>
                    <tr>
                        <td valign="top"><?php echo $i; ?></td>
                        <td valign="top">
                            <?php echo trim($document['original_file_name']); ?>
                                                     
                        </td>
                        <td valign="top">
                            <?php echo trim($document['file_type']); ?>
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
					
					
					
					
					
				
					
					
					
					
					
					