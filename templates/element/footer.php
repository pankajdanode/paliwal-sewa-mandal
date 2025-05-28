<?php
 use Cake\Core\Configure;
?>


<footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <?php echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'100','width'=>'']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'m-l-10'])); ?>
            
          <div class="footer-contact pt-3">
            <p>Paliwal Sewa Mandal</p>
            <p>Sitabuldi, Nagpur - 440012</p>
            <p>Maharashtra, India</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+91 97663 12484</span></p>
            <p><strong>Email:</strong> <span><?php echo Configure::read('SERVER_ADMIN');?></span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-twitter-x"></i>','javascript:void(0);',['title'=>'Twitter','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-facebook"></i>','javascript:void(0);',['title'=>'facebook','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-instagram"></i>','javascript:void(0);',['title'=>'instagram','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-linkedin"></i>','javascript:void(0);',['title'=>'LinkedIn','class'=>''])); ?>
            
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>About Us</h4>
          <ul>
            <li class="active">
              <?php echo htmlspecialchars_decode($this->Html->link('Home','/',['title'=>'Home','class'=>($menu == 'home' ? 'active' : '')])); ?>
            </li>
            <li>
                <?php echo htmlspecialchars_decode($this->Html->link('About Us','/aboutus',['title'=>'About Us','class'=>($menu == 'about' ? 'active' : '')])); ?>
            </li>
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Maharaja Paliwaal','/maharaja-paliwaal',['title'=>'Maharaja Paliwaal','class'=>($menu == 'maharaja-paliwaal' ? 'active' : '')])); ?></li> -->
                        
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Paliwaal Gotra & Details','/gotra-details',['title'=>'Paliwal Gotra & Details','class'=>($menu == 'gotra-details' ? 'active' : '')])); ?></li> -->
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Aarti Paliwal Ji Ki','/aarti',['title'=>'Aarti Paliwal Ji Ki','class'=>($menu == 'aarti' ? 'active' : '')])); ?></li> -->
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Disinguished Paliwaal','/disinguished-paliwaal',['title'=>'Disinguished Paliwaal','class'=>($menu == 'disinguished-paliwaal' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Office Bearers</h4>
          <ul>
            <li><?php echo htmlspecialchars_decode($this->Html->link('Head Office','/head-office',['title'=>'Head Office','class'=>($menu == 'head-office' ? 'active' : '')])); ?></li> 
                        
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Advisory Committee','/advisory-committee',['title'=>'Advisory Committee','class'=>($menu == 'advisory-committee' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('All Presidents','/all-presidents',['title'=>'All Presidents','class'=>($menu == 'all-presidents' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Block Members','/block-members',['title'=>'Block Members','class'=>($menu == 'block-members' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Our Coordinators','/our-coordinators',['title'=>'Our Coordinators','class'=>($menu == 'our-coordinators' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Parichay Sammelan</h4>
          <ul>
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('About Parichay Sammelan','/about-parichay-sammelan',['title'=>'About Parichay Sammelan','class'=>($menu == 'head-office' ? 'active' : '')])); ?></li> -->
            <li><?php echo htmlspecialchars_decode($this->Html->link('Online Registration','/parichay-online-registration',['title'=>'Online Registration','class'=>($menu == 'parichay-online-registration' ? 'active' : '')])); ?></li>
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Photo Gallery','/parichay-sammelan-photo-gallery',['title'=>'Photo Gallery','class'=>($menu == 'parichay-sammelan-photo-gallery' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <!-- 
            <li><?php //echo htmlspecialchars_decode($this->Html->link('Photos','/photos',['title'=>'Photos','class'=>($menu == 'photos' ? 'active' : '')])); ?></li>
            <li><?php //echo htmlspecialchars_decode($this->Html->link('Videos','/videos',['title'=>'Videos','class'=>($menu == 'videos' ? 'active' : '')])); ?></li>
            <li> -->
              <?php echo htmlspecialchars_decode($this->Html->link('Media & News','/media-news',['title'=>'Media & News','class'=>($menu == 'media-news' ? 'active' : '')])); ?> 
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('Privacy Policy','/privacy',['title'=>'Privacy Policy','class'=>($menu == 'privacy' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('Terms and Conditions','/terms',['title'=>'Media & News','class'=>($menu == 'terms' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('FAQ','/faq',['title'=>'FAQ','class'=>($menu == 'faq' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('Contact Us','/contactus',['title'=>'Media & News','class'=>($menu == 'media-news' ? 'active' : '')])); ?>
            </li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Paliwal Sewa Mandal</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        
      </div>
    </div>

</footer>

