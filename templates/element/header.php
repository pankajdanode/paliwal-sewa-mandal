<?php $menu = $menu ?? ''; ?>


<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$this->Identity->isLoggedIn();
$userID = $this->Identity->get('id'); //echo $userID;
$isAdmin = $this->Identity->get('is_admin'); //echo $isAdmin;
/*$userData = $session->read('User'); //print_r($userData); exit;
if(isset($userData['type'])){
    $userType = $userData['type'];
}*/


$submenu = '';
if($this->getRequest()->getParam('submenu')){
    $submenu = $this->getRequest()->getParam('submenu');
}

?>

<style type="text/css">
    
   /* body {
  padding-top: 200px;
}

.logo-wrapper {
  width: 100%;
  position: fixed;
  top: 0;
  z-index: 1040;
  transition: all 0.4s ease;
  background-color: #fff;
}

.logo-wrapper.shrink {
  padding: 5px 0;
}

.logo-wrapper img {
  max-width: 100%;
  height: auto;
  transition: height 0.4s ease;
}

.logo-wrapper.shrink img {
  height: 50px;
  object-fit: contain;
}

.header {
  top: 150px;
  transition: top 0.4s ease;
}

.logo-wrapper.shrink + #header {
  top: 80px;
} */
  </style>
  
  <!-- Logo Section -->
        <!--<div class="logo-wrapper py-3 text-center shadow-sm">
            <?php //echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'50px','width'=>'', 'id'=>"logo"]),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>($menu == 'home' ? 'active' : '')])); ?>
        </div> -->

<header id="header" class="header d-flex align-items-center fixed-top">

    
    <div class="container position-relative d-flex align-items-center justify-content-between">

       <?php echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'','width'=>'']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'logo d-flex align-items-center me-auto me-xl-0'])); ?>
       <!-- <a href="/" class="logo d-flex align-items-center me-auto me-xl-0">   
            <?php //echo htmlspecialchars_decode($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'200','width'=>''])); ?> 
        </a> -->


        <nav id="navmenu" class="navmenu">
            <ul>
                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>($menu == 'home' ? 'active' : '')])); ?>
                    </li>
                
                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('हमारे बारे में','/aboutus',['title'=>'हमारे बारे में','class'=>($menu == 'about' ? 'active' : '')])); ?>
                </li>
                 <!--
                <li>
                    <?php //echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> हमारे बारे में','/aboutus',['title'=>'About Us','class'=>($menu == 'about' ? 'active' : '')])); ?>
                    <?php //echo htmlspecialchars_decode($this->Html->link('प्रधान कार्यालय','/head-office',['title'=>'प्रधान कार्यालय','class'=>($submenu == 'head-office' ? 'active' : '')])); ?>
                </li> -->
                <!--
                <li class="dropdown">
                    <?php //echo htmlspecialchars_decode($this->Html->link('<span>About Paliwaal</span> <i class="bi bi-chevron-down toggle-dropdown"></i>','/aboutus',['title'=>'About Us','class'=>($menu == 'about' ? 'active' : '')])); ?>
                    
                    <ul>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Maharaja Paliwaal','/maharaja-paliwaal',['title'=>'Maharaja Paliwaal','class'=>($submenu == 'maharaja-paliwaal' ? 'active' : '')])); ?></li>
                        
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Paliwaal Gotra & Details','/gotra-details',['title'=>'Paliwaal Gotra & Details','class'=>($submenu == 'gotras' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Aarti Paliwal Ji Ki','/aarti',['title'=>'Aarti Paliwal Ji Ki','class'=>($submenu == 'aarti' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Disinguished Paliwaal','/disinguished-paliwaal',['title'=>'Disinguished Paliwaal','class'=>($submenu == 'disinguished-paliwaal' ? 'active' : '')])); ?></li>
                    </ul>
                </li> -->
                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('<span>कार्यकारिणी</span> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'कार्यकारिणी','class'=>($menu == 'office-bearers' ? 'active' : '')])); ?>
                    <ul>
                        <li class=""><?php echo htmlspecialchars_decode($this->Html->link('वर्तमान  कार्यकारिणी','/head-office',['title'=>'वर्तमान  कार्यकारिणी','class'=>($submenu == 'head-office' ? 'active' : '')])); ?></li>
                        <li><?php echo htmlspecialchars_decode($this->Html->link('१९६५ से २०२५ तक','/all-presidents',['title'=>'१९६५ से २०२५ तक','class'=>($submenu == 'all-presidents' ? 'active' : '')])); ?></li>
                        <li><?php echo htmlspecialchars_decode($this->Html->link('आजीवन सदस्य सूची','/advisory-committee',['title'=>'आजीवन सदस्य सूची','class'=>($submenu == 'advisory-committee' ? 'active' : '')])); ?></li>
                         <li><?php //echo htmlspecialchars_decode($this->Html->link('सलाहकार समिति','/advisory-committee',['title'=>'सलाहकार समिति','class'=>($submenu == 'advisory-committee' ? 'active' : '')])); ?></li>
                        <!--
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('सलाहकार समिति','/advisory-committee',['title'=>'सलाहकार समिति','class'=>($submenu == 'advisory-committee' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('All Presidents','/all-presidents',['title'=>'All Presidents','class'=>($submenu == 'all-presidents' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Block Members','/block-members',['title'=>'Block Members','class'=>($submenu == 'block-members' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Our Coordinators','/our-coordinators',['title'=>'Our Coordinators','class'=>($submenu == 'our-coordinators' ? 'active' : '')])); ?></li>
                        -->
                    </ul>
                </li>
                <!--
                <li class="dropdown">                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('<span>Parichay Sammelan</span> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Parichay Sammelan','class'=>($menu == 'parichay' ? 'active' : '')])); ?>
                    <ul>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('About Parichay Sammelan','/about-parichay-sammelan',['title'=>'About Parichay Sammelan','class'=>($submenu == 'about-parichay-sammelan' ? 'active' : '')])); ?></li>
                        
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Online Registration','/parichay-online-registration',['title'=>'Online Registration','class'=>($submenu == 'parichay-online-registration' ? 'active' : '')])); ?></li>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Photo Gallery','/parichay-sammelan-photo-gallery',['title'=>'Photo Gallery','class'=>($submenu == 'parichay-sammelan-photo-gallery' ? 'active' : '')])); ?></li>
                       
                    </ul>
                </li> -->
                <!--
                <li class="dropdown">
                    
                    <?php //echo htmlspecialchars_decode($this->Html->link('<span>Gallery</span> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Gallery','class'=>($menu == 'gallery' ? 'active' : '')])); ?>
                    <ul>
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Photos','/photos',['title'=>'Photos','class'=>($submenu == 'photos' ? 'active' : '')])); ?></li>
                        
                        <li><?php //echo htmlspecialchars_decode($this->Html->link('Videos','/videos',['title'=>'Videos','class'=>($submenu == 'videos' ? 'active' : '')])); ?></li>                        
                       
                    </ul>
                </li> -->

                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('वार्षिक अहवाल','/varshik-ahwal',['title'=>'वार्षिक अहवाल','class'=>($menu == 'varshikahwal' ? 'active' : '')])); ?>
                </li>
                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('संविधान','/sanvidhan',['title'=>'संविधान','class'=>($menu == 'sanvidhan' ? 'active' : '')])); ?>
                </li>
                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('समाचार','/media-news',['title'=>'मीडिया और समाचार','class'=>($menu == 'media-news' ? 'active' : '')])); ?>
                </li>
                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('स्कॉलरशिप','/scholarships',['title'=>'स्कॉलरशिप','class'=>($menu == 'scholarships' ? 'active' : '')])); ?>
                </li>
                <!--
                <li>
                    <?php //echo htmlspecialchars_decode($this->Html->link('Portfolio','/portfolio',['title'=>'Portfolio','class'=>($menu == 'portfolio' ? 'active' : '')])); ?>
                </li>
                <li>
                    <?php //echo htmlspecialchars_decode($this->Html->link('Gallery','/pricing',['title'=>'Pricing','class'=>($menu == 'pricing' ? 'active' : '')])); ?>
                </li>
                <li>
                    <?php //echo htmlspecialchars_decode($this->Html->link('Team','/team',['title'=>'Team','class'=>($menu == 'team' ? 'active' : '')])); ?>
                </li>  -->   
                  
                
                <li>
                    <?php 
                    echo htmlspecialchars_decode($this->Html->link('परिचय पत्र','/parichaypatra',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>($menu == 'parichay' ? 'active' : '').' d-block d-sm-none']));
                    //echo htmlspecialchars_decode($this->Html->link('परिचय पत्र','/parichay-online-registration',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>($menu == 'parichay' ? 'active' : '').' d-block d-sm-none'])); ?>
                </li>
                

                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('संपर्क करें','/contactus',['title'=>'संपर्क करें','class'=>($menu == 'contactus' ? 'active' : '')])); ?>
                </li>


                <?php if ($this->Identity->isLoggedIn()){ ?>
                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-person"></i> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Users','class'=>($menu == 'gallery' ? 'active' : '')])); ?>
                    <ul>
                        <?php if($isAdmin ==1){?>
                        <li><?php echo htmlspecialchars_decode($this->Html->link('Dashboard','/admin/users/dashboard',['title'=>'Dashboard','class'=>($submenu == 'dashboard' ? 'active' : '')])); ?></li>
                        <?php }?>
                        
                        <li><?php echo htmlspecialchars_decode($this->Html->link('Profile','/users/profile',['title'=>'Profile','class'=>($submenu == 'profile' ? 'active' : '')])); ?></li>
                          
                        <li><?php echo htmlspecialchars_decode($this->Html->link('Change Email','/users/changeemail',['title'=>'Change Email','class'=>($submenu == 'changeemail' ? 'active' : '')])); ?></li>
                           
                        <li><?php echo htmlspecialchars_decode($this->Html->link('Change Password','/users/changepassword',['title'=>'Change Password','class'=>($submenu == 'changepassword' ? 'active' : '')])); ?></li>
                         
                         <li><?php echo htmlspecialchars_decode($this->Html->link('Logout','/users/logout',['title'=>'Logout','class'=>($submenu == 'logout' ? 'active' : '')])); ?></li>                        
                       
                    </ul>
                </li> 
                <?php }?>
               
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <?php if (!$this->Identity->isLoggedIn()){ ?>
      <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> परिचय पत्र ','/parichaypatra',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>'btn-getstarted d-none d-sm-inline-block'])); ?>
      <?php }?>

    </div>
</header>

<script>
    /* const logoWrapper = document.querySelector('.logo-wrapper');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 80) {
        logoWrapper.classList.add('shrink');
      } else {
        logoWrapper.classList.remove('shrink');
      }
    }); */ 
  </script>
