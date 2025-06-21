
<?php 
use Cake\Core\Configure;
//print_r($user); exit;
$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
$dobUser = $user->user_detail->dob ? $user->user_detail->dob->format('l, d F Y') : '';
?>

 <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="1000" style="margin: auto;" class="email-container">
            
           
            <!-- 1 Column Text : BEGIN -->
            <tr>
                <td bgcolor="#ffffff" style="padding: 30px 20px 30px 10px;; font-family: verdana; font-size: 14px; line-height: 20px; color: #555555;">
                    
                <p style="color:#3482ad; font-size:19px;">प्रिय <?php echo ucfirst(trim($user->user_detail->full_name)); ?> जी,</p>
                
                <p>हम आपका <b>परिचय पत्र (Parichay Patra)</b> जमा करने के लिए धन्यवाद करते हैं। आपकी जानकारी सफलतापूर्वक प्राप्त हो गई है और समीक्षा प्रक्रिया में है । </p>

                <p>आपका सदस्य पहचान क्रमांक <strong><?php echo ucfirst(trim($user->unique_id)); ?> </strong> है । कृपया इसे संभालकर रखें । </p>

                <p>यदि किसी अतिरिक्त जानकारी या स्पष्टता की आवश्यकता होगी, तो हमारी टीम आपके द्वारा दिए गए संपर्क विवरणों पर आपसे संपर्क करेगी । </p>
                <p>यदि आपके कोई प्रश्न हैं या आप अपनी जानकारी को अपडेट करना चाहते हैं, तो कृपया हमसे [संपर्क ईमेल या फ़ोन नंबर] पर संपर्क करें । </p>

                <p>आपकी सक्रिय भागीदारी और सहयोग के लिए एक बार फिर धन्यवाद । </p>

                <p>आपके द्वारा भेजी गई जानकारी नीचे दी गई है:</p>

                <h3>सदस्यता का विवरण : </h3>

                <ul>
                    <li>सदस्य पहचान क्रमांक : <strong><?php echo ucfirst(trim($user->unique_id)); ?></li>
                    <li><strong>परिवार के मुख्य व्यक्ती का नाम : </strong> <?php echo ucfirst(trim($user->user_detail->full_name)); ?></li>
                    <li>
                        <strong>ई-मेल : </strong> <?php echo ucfirst(trim($user->username)); ?>, 
                        <strong>मोबाईल नंबर : </strong> <?php echo ucfirst(trim($user->user_detail->mobile)); ?>
                    </li>
                    <li>
                        <strong>आयु : </strong> <?php echo ucfirst(trim($user->user_detail->age)); ?>, 
                        <strong>जन्म तिथि : </strong> <?php echo ucfirst(trim($dobUser)); ?>
                    </li>
                    <li>
                        <strong>लिंग : </strong> <?php echo ucfirst(trim($user->user_detail->gender)); ?>,
                        <strong>रक्त समूह : </strong> <?php echo ucfirst(trim($user->user_detail->blood_group)); ?>
                    </li>
                    <li>
                        <strong>गोत्र : </strong> <?php echo ucfirst(trim($user->user_detail->gotra)); ?>,
                        <strong>उपजाती : </strong> <?php echo ucfirst(trim($user->user_detail->upjati)); ?>, 
                    </li>
                    <li>
                        <strong>राजस्थान  का  मूल गाव : </strong> <?php echo ucfirst(trim($user->user_detail->marwad_gaon)); ?>,
                        <strong>राज्य : </strong> <?php echo ucfirst(trim($user->user_detail->state)); ?>
                    </li>
                    <li>
                        <strong>जिला : </strong> <?php echo ucfirst(trim($user->user_detail->district)); ?>, 
                        <strong>तहसील/तालुका/प्रखंड : </strong> <?php echo ucfirst(trim($user->user_detail->sub_district)); ?>,
                        <strong>पिन कोड (डाक-कोड) : </strong> <?php echo ucfirst(trim($user->user_detail->pincode)); ?>
                    </li>
                    <li><strong>पूर्ण डाक पता : </strong> <?php echo ucfirst(trim($user->user_detail->address)); ?></li>
                    <li>
                        <strong>शिक्षा : </strong> <?php echo ucfirst(trim($user->user_detail->education)); ?>, 
                        <strong>रोज़गार / व्यवसाय विवरण : </strong> <?php echo ucfirst(trim($user->user_detail->employment)); ?>
                    </li>
                    <li>
                        <strong>व्यक्तित्व के बारे में : </strong> <?php echo ucfirst(trim($user->user_detail->aboutme)); ?>,
                       
                    </li>
                </ul>

                <h3>परिवार के सदस्य:</h3>
                <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10%">परिवार प्रमुख से संबंध</th>
                        <th width="40%">नाम एवं अन्य जानकारी</th>
                        <th width="10%">वैवाहिक स्थिति</th>
                        <th width="40%">वैवाहिक विवरण</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($user->family_members as $fmember){
                        $relation = $fmember->reletion_with_family_head;
				        $dob = $fmember->dob ? $fmember->dob->format('l, d F Y') : '';    
                    ?>
                    <tr>
                        <td valign="top"><?php echo $relation; ?></td>
                        <td valign="top">
                            <b>नाम</b> - <?php echo trim($fmember->full_name); ?> <br>
                            <b>लिंग</b> - <?php echo trim($fmember->gender); ?> <br>
                            <b>आयु</b> - <?php echo trim($fmember->age); ?> <br>
                            <b>रक्त समूह</b> - <?php echo trim($fmember->blood_group); ?> <br>
                            <b>जन्म तिथि</b> - <?php echo trim($dob); ?> <br>
                            <b>उच्च शिक्षा</b> - <?php echo trim($fmember->education); ?> <br>
                            <b>रोज़गार/व्यवसाय</b> - <?php echo trim($fmember->employment); ?> <br>
                            <b>वर्तमान पता</b> - <?php echo trim($fmember->present_address); ?> <br>
                            <b>व्यक्तित्व के बारे में</b> - <?php echo trim($fmember->aboutme); ?> <br>                            
                        </td>
                        <td valign="top"><?php echo trim($fmember->marital_status); ?></td>
                        <td valign="top">
                            <?php 
                            if($fmember->marital_status=='विवाहित'){
                                $title_1 = $marital_titles[$relation]['title_1'];
                                $title_2 = $marital_titles[$relation]['title_2'];
                            ?>
                                <b><?php echo $title_1;?> </b> - <?php echo trim($fmember->marital_full_name); ?> <br>
                                <b><?php echo $title_2;?> </b> - <?php echo trim($fmember->marital_full_address); ?> <br>
                                <b>गोत्र </b> - <?php echo trim($fmember->marital_gotra); ?> <br>
                                <b>उपजाती</b> - <?php echo trim($fmember->marital_upjati); ?> <br>
                                <b>नगर/शहर</b> - <?php echo trim($fmember->marital_city); ?> <br>
                                <b>राज्य</b> - <?php echo trim($fmember->marital_state); ?> <br>
                                <b>मोबाईल नंबर</b> - <?php echo trim($fmember->marital_mobile); ?> 
                            <?php
                            } 
                            ?>

                             <?php if($fmember->marital_status=='अन्य(विधवा/विधुर)'){ ?>                               
                                <b>स्वर्गवासी पती/पत्नी का नाम</b> - <?php echo trim($fmember->late_husband_wife); ?> 
                            <?php } ?>
                            
                        </td>                    
                    </tr>
                    <?php }?>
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
					
					
					
					
					
				
					
					
					
					
					
					