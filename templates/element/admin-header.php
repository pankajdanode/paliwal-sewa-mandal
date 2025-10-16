<?php 
use Cake\Core\Configure;

$menu = $menu ?? '';       // ✅ Prevent undefined variable warning
$submenu = $submenu ?? ''; // ✅ Prevent undefined variable warning

$session = $this->getRequest()->getSession();
$this->Identity->isLoggedIn();
$userID = $this->Identity->get('id');
$isAdmin = $this->Identity->get('is_admin');

if($this->getRequest()->getParam('submenu')){
    $submenu = $this->getRequest()->getParam('submenu');
}
?>


<style type="text/css">
 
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
                    <?php echo htmlspecialchars_decode($this->Html->link('Dashboard','/admin/users/dashboard',['title'=>'Dashboard','class'=>($menu == 'dashboard' ? 'active' : '')])); ?>
                </li>
                
                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Members','/admin/users/members',['title'=>'Members','class'=>($menu == 'members' ? 'active' : '')])); ?>
                </li>

                 <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Karyakarini','/admin/users/karyakarini',['title'=>'Karyakarini','class'=>($menu == 'karyakarini' ? 'active' : '')])); ?>
                </li>

                  <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Annual Report','/admin/users/annual_report',['title'=>'Annual Report','class'=>($menu == 'annual_report' ? 'active' : '')])); ?>
                </li>

                 <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Savidhan','/admin/users/savidhan',['title'=>'Savidhan','class'=>($menu == 'savidhan' ? 'active' : '')])); ?>
                </li>

                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('News','/admin/users/news',['title'=>'News','class'=>($menu == 'news' ? 'active' : '')])); ?>
                </li>

                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Scholarships','/admin/scholarships/',['title'=>'Scholarships','class'=>($menu == 'scholarships' ? 'active' : '')])); ?>
                </li>

                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Events','/admin/events/',['title'=>'Events','class'=>($menu == 'events' ? 'active' : '')])); ?>
                </li>


                <?php if ($this->Identity->isLoggedIn()){ ?>
                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-person"></i> <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Admin','class'=>($menu == 'admin' ? 'active' : '')])); ?>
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
      <?php echo htmlspecialchars_decode($this->Html->link('<i class="tm-icon zmdi zmdi-home"></i> परिचय पत्र ','/parichay-online-registration',['title'=>'परिचय पत्र - ऑनलाइन पंजीकरण','class'=>'btn-getstarted d-none d-sm-inline-block'])); ?>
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
