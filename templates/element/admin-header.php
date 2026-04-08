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
                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Manage <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Admin','class'=>($menu == 'manage' ? 'active' : '')])); ?>
                    <ul>

                        <li class="dropdown"> <?php echo htmlspecialchars_decode($this->Html->link('<span>Karyakarinis</span> <i class="bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Karyakarinis','class'=>($menu == 'manage' ? 'active' : '')])); ?>
                            <ul>
                                <li><?php echo htmlspecialchars_decode($this->Html->link('Vartaman','/admin/executive-members?type=1',['title'=>'Vartaman','class'=>($submenu == 'executivemembers' ? 'active' : '')])); ?></li>
                                <li><?php echo htmlspecialchars_decode($this->Html->link('1965 To 2025','/admin/executive-members?type=2',['title'=>'1965 To 2025','class'=>($submenu == 'executivemembers' ? 'active' : '')])); ?></li>
                                <li><?php echo htmlspecialchars_decode($this->Html->link('Life Time','/admin/executive-members?type=3',['title'=>'Lifetime','class'=>($submenu == 'executivemembers' ? 'active' : '')])); ?></li>
                            
                            </ul>
                        </li>

                        <li><?php echo htmlspecialchars_decode($this->Html->link('News & Media','/admin/news/',['title'=>'News & Media','class'=>($submenu == 'newsmedia' ? 'active' : '')])); ?></li>

                        <li class="">
                            <?php echo htmlspecialchars_decode($this->Html->link('Events','/admin/events/',['title'=>'Events','class'=>($submenu == 'events' ? 'active' : '')])); ?>
                        </li>
                          
                        <!-- <li class="">
                            <?php //echo htmlspecialchars_decode($this->Html->link('Karyakarini','/admin/karyakarini/',['title'=>'Karyakarini','class'=>($submenu == 'karyakarini' ? 'active' : '')])); ?>
                        </li> -->

                        <li class="">
                            <?php echo htmlspecialchars_decode($this->Html->link('Varshik Ahwal','/admin/annual-reports/',['title'=>'Varshik Ahwal','class'=>($submenu == 'annual_report' ? 'active' : '')])); ?>
                        </li>

                        <li class="">
                            <?php echo htmlspecialchars_decode($this->Html->link('Savidhan','/admin/savidhan/',['title'=>'Savidhan','class'=>($submenu == 'savidhan' ? 'active' : '')])); ?>
                        </li>             
                       
                    </ul>
                </li>

                <!-- <li class="active">
                    <?php 
                    //echo htmlspecialchars_decode($this->Html->link('Families','/admin/users/families',['title'=>'Families','class'=>($menu == 'families' ? 'active' : '')])); ?>
                </li> -->

                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Parichay Patra','/admin/family-heads/',['title'=>'Parichay Patra','class'=>($menu == 'familyheads' ? 'active' : '')])); ?>
                </li>
                <li class="active">
                    <?php echo htmlspecialchars_decode($this->Html->link('Scholarships','/admin/scholarships/',['title'=>'Scholarships','class'=>($menu == 'scholarships' ? 'active' : '')])); ?>
                </li>

                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Masters <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Masters','class'=>($menu == 'masters' ? 'active' : '')])); ?>
                    <ul>
                        <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Categories','/admin/categories/',['title'=>'Categories','class'=>($submenu == 'categories' ? 'active' : '')])); ?></li> -->

                        <li><?php echo htmlspecialchars_decode($this->Html->link('Designations','/admin/designations/',['title'=>'Designations','class'=>($submenu == 'designations' ? 'active' : '')])); ?></li>

                        <li class="">
                            <?php echo htmlspecialchars_decode($this->Html->link('Historical Records','/admin/historical-records/',['title'=>'Historical Records','class'=>($submenu == 'historical_records' ? 'active' : '')])); ?>
                        </li>      
                       
                    </ul>
                </li>

                 


                


                <?php if ($this->Identity->isLoggedIn()){ ?>
                <li class="dropdown">
                    
                    <?php echo htmlspecialchars_decode($this->Html->link('Account <i class="bi bi-chevron-down toggle-dropdown"></i>','javascript:void(0);',['title'=>'Admin','class'=>($menu == 'admin' ? 'active' : '')])); ?>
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

                <li class="">
                    <?php echo htmlspecialchars_decode($this->Html->link('Logout','/users/logout',['title'=>'Logout','class'=>($menu == 'logout' ? 'active' : '')])); ?>
                </li>
               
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
