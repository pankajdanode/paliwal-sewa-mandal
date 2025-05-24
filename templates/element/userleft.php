<?php 
$session = $this->request->session();
$userData = $session->read('User'); //print_r($userData); exit;
$profilePic = (isset($userData['profilepic']) && $userData['profilepic'] !='') ? '/files/users/'.$userData['id'].'/'.$userData['profilepic'] : '/img/nophoto.jpg';
$data =json_decode($this->requestAction('/users/basicinfo/'),true); 
//print_r($data); //exit;
$email = $data['user']['username'];
$phoneNumber = $data['user']['user_detail']['phoneNumber'];
$address = $data['user']['user_detail']['address'];
$city = $data['user']['user_detail']['city'];
$state = $data['user']['user_detail']['state'];
$facebookId = $data['user']['user_detail']['facebookId'];
$twitterId = $data['user']['user_detail']['twitterId'];

?>

<div class="pm-overview c-overflow">
    <div class="pmo-pic">
        <div class="p-relative">
            <a href=""> <?php echo $this->Html->image($profilePic,['class'=>'img-responsive']); ?></a>
                                    
            <!-- <div class="dropdown pmop-message">
                <a data-toggle="dropdown" href="" class="btn bgm-white btn-float z-depth-1">
                    <i class="zmdi zmdi-comment-text-alt"></i></a>
                                        
                <div class="dropdown-menu">
                    <textarea placeholder="Write something..."></textarea>
                        <button class="btn bgm-green btn-float"><i class="zmdi zmdi-mail-send"></i></button>
                </div>
            </div> -->
                                    
            
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-camera"></i> <span class="hidden-xs">Update Profile  Picture</span>','/users/settings/',['title'=>'Update Profile  Picture', 'class'=>"pmop-edit"])); ?>
        </div>
                                
        <div class="pmo-stat">
            
            <!-- Total Connections -->
            <?php echo $userData['fname'].' '.$userData['lname'];?>
        </div> 
    </div>
                            
    <div class="pmo-block pmo-contact hidden-xs">
        
        <h2>Contact</h2>
        <ul>
            <li><i class="zmdi zmdi-email"></i> <?php echo $email;?></li>

            <?php if(isset($phoneNumber) && $phoneNumber !=''){ ?>
            <li><i class="zmdi zmdi-phone"></i> <?php echo $phoneNumber;?></li>
            <?php }?>
            
            <?php if(isset($facebookId) && $facebookId !=''){ ?>
            <li><i class="zmdi zmdi-facebook-box"></i> <?php echo $facebookId;?></li>
            <?php }?>

            <?php if(isset($twitterId) && $twitterId !=''){ ?>
            <li><i class="zmdi zmdi-twitter"></i> <?php echo $twitterId;?></li>
            <?php }?>

            <?php if(isset($address) && $address !=''){ ?>
            <li><i class="zmdi zmdi-pin"></i>
                <address class="m-b-0 ng-binding">
                <?php if(isset($address) && $address !=''){ ?>
                <?php echo $address;?>,<br>
                <?php }?>
                <?php if(isset($city) && $city !=''){ ?>
                <?php echo $city;?>,<br>
                <?php }?>
                <?php if(isset($state) && $state !=''){ ?>
                <?php echo $state;?>
                <?php }?>

                </address>
            </li>
            <?php }?>
            
        </ul>
    </div>
                            
  
</div>