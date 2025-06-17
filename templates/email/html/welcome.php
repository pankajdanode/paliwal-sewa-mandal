
<?php 
use Cake\Core\Configure;
?>

 <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="1000" style="margin: auto;" class="email-container">
            
           
            <!-- 1 Column Text : BEGIN -->
            <tr>
                <td bgcolor="#ffffff" style="padding: 30px 20px 30px 10px;; font-family: verdana; font-size: 14px; line-height: 20px; color: #555555;">
                    
                <div style="color:#3482ad; font-size:19px;">Dear <?php //echo ucfirst(trim($name)); ?>,</div>
                
                <p>Thank you for your Interest in <b><?php //echo $title; ?></b> and for booking your tickets on our website. Please download your tickets from <b>"My Bookings"</b> with the Unique Barcode. Please print it and bring it to the event for your entry. </p>

                <p>Please find your booking details below.</p>

                <img src="<?php //echo SITEURL.$workshopImg;?>"  width="" alt="<?php //echo $title;?>" border="0" height="200" title="<?php echo $title;?>" >

                <h3><?php //echo $title;?></h3>
                <p>
                <b>When - </b>  <?php //echo $date;?><br>
                <b>From - </b> <?php //echo $from.' - To - '.$to;?><br>
                <b>Type - </b> <?php //echo $feeTitle;?><br>
                <b>Quantity - </b> <?php //echo $quantity;?><br>
                <b>Amount - </b> <?php //echo $amount;?><br>
                <b>Where - </b> <?php //echo $address;?>
                </p>
			
           
			
			    <p>​Team <?php echo Configure::read('SITENAME');?> is looking forward to welcomes you.</p>

                <p>
                Thanks & Regards, <br>
                Team <?php echo Configure::read('SITENAME');?>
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
					
					
					
					
					
				
					
					
					
					
					
					