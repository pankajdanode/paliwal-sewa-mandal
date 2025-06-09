<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
if(isset($userData['type'])){
    $userType = $userData['type'];
}


$submenu = '';
if($this->getRequest()->getParam('submenu')){
    $submenu = $this->getRequest()->getParam('submenu');
}

?>

<style>

</style>

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

       <?php //echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'60','width'=>'']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'align-items-center'])); ?>
       <a href="/" class="logo d-flex align-items-center me-auto me-xl-0">   
            <?php echo htmlspecialchars_decode($this->Html->image('/img/logo.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'200','width'=>''])); ?> &nbsp;                   
            <h3 class="sitename"><?php echo Configure::read('SITENAME_MAR');?></h3>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>($menu == 'home' ? 'active' : '')])); ?>
                    </li>
                
                <li>
                    <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> हमारे बारे में','/aboutus',['title'=>'हमारे बारे में','class'=>($menu == 'about' ? 'active' : '')])); ?>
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
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('<span>पदाधिकारी</span> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'पदाधिकारी','class'=>($menu == 'office-bearers' ? 'active' : '')])); ?>
                    <ul>
                        <li class=""><?php echo htmlspecialchars_decode($this->Html->link('प्रधान कार्यालय','/head-office',['title'=>'प्रधान कार्यालय','class'=>($submenu == 'head-office' ? 'active' : '')])); ?></li>
                        <li><?php echo htmlspecialchars_decode($this->Html->link('सभी अध्यक्ष','/all-presidents',['title'=>'सभी अध्यक्ष','class'=>($submenu == 'all-presidents' ? 'active' : '')])); ?></li>
                         <li><?php echo htmlspecialchars_decode($this->Html->link('सलाहकार समिति','/advisory-committee',['title'=>'सलाहकार समिति','class'=>($submenu == 'advisory-committee' ? 'active' : '')])); ?></li>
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
                    <?php echo htmlspecialchars_decode($this->Html->link('मीडिया और समाचार','/media-news',['title'=>'मीडिया और समाचार','class'=>($menu == 'media-news' ? 'active' : '')])); ?>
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
                    <?php echo htmlspecialchars_decode($this->Html->link('संपर्क करें','/contactus',['title'=>'संपर्क करें','class'=>($menu == 'contactus' ? 'active' : '')])); ?>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      
      <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> परिचय पत्र ','/parichay-online-registration',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>'btn-getstarted'])); ?>

    </div>
</header>
