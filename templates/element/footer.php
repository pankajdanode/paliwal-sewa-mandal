<?php
 use Cake\Core\Configure;
?>
<?php $menu = $menu ?? ''; ?>

<footer id="footer" class="footer light-background">

    <div class="container footer-top">
     
      
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <?php //echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'100','width'=>'']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'m-l-10'])); ?>
            
          <div class="footer-contact pt-3">
            <!-- <p>पालीवाल सेवा मंडल,</p>
            <p>सीताबर्डी, नागपुर - 440012, </p>
            <p>महाराष्ट्र, भारत</p>  -->
            <p class="mt-1"><strong>फोन नंबर :</strong> <span><?php echo Configure::read('ADMIN_CONTACT');?></span></p>
            <p class=""><strong>मोबाइल :</strong> <span><?php echo Configure::read('ADMIN_CONTACT_MOBILE');?></span></p>
            <p><strong>ईमेल:</strong> <span><?php echo Configure::read('SERVER_ADMIN');?></span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-twitter-x"></i>','javascript:void(0);',['title'=>'Twitter','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-facebook"></i>','javascript:void(0);',['title'=>'facebook','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-instagram"></i>','javascript:void(0);',['title'=>'instagram','class'=>''])); ?>
            <?php echo htmlspecialchars_decode($this->Html->link('<i class="bi bi-linkedin"></i>','javascript:void(0);',['title'=>'LinkedIn','class'=>''])); ?>
            
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>हमारे बारे में</h4>
          <ul>
            <li class="active">
              <?php echo htmlspecialchars_decode($this->Html->link('मुख्य पृष्ठ','/',['title'=>'मुख्य पृष्ठ','class'=>($menu == 'home' ? 'active' : '')])); ?>
            </li>
            <li>
                <?php echo htmlspecialchars_decode($this->Html->link('हमारे बारे में','/aboutus',['title'=>'हमारे बारे में','class'=>($menu == 'about' ? 'active' : '')])); ?>
            </li>
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Maharaja Paliwaal','/maharaja-paliwaal',['title'=>'Maharaja Paliwaal','class'=>($menu == 'maharaja-paliwaal' ? 'active' : '')])); ?></li> -->
                        
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Paliwaal Gotra & Details','/gotra-details',['title'=>'Paliwal Gotra & Details','class'=>($menu == 'gotra-details' ? 'active' : '')])); ?></li> -->
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Aarti Paliwal Ji Ki','/aarti',['title'=>'Aarti Paliwal Ji Ki','class'=>($menu == 'aarti' ? 'active' : '')])); ?></li> -->
            <!--  <li><?php //echo htmlspecialchars_decode($this->Html->link('Disinguished Paliwaal','/disinguished-paliwaal',['title'=>'Disinguished Paliwaal','class'=>($menu == 'disinguished-paliwaal' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>कार्यालय अधिकारी</h4>
          <ul>
            <li><?php echo htmlspecialchars_decode($this->Html->link('मुख्य कार्यालय','/head-office',['title'=>'मुख्य कार्यालय','class'=>($menu == 'head-office' ? 'active' : '')])); ?></li> 
                        
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Advisory Committee','/advisory-committee',['title'=>'Advisory Committee','class'=>($menu == 'advisory-committee' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('All Presidents','/all-presidents',['title'=>'All Presidents','class'=>($menu == 'all-presidents' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Block Members','/block-members',['title'=>'Block Members','class'=>($menu == 'block-members' ? 'active' : '')])); ?></li> -->
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Our Coordinators','/our-coordinators',['title'=>'Our Coordinators','class'=>($menu == 'our-coordinators' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>परिचय सम्मेलन, शैक्षणिक सहायता</h4>
          <ul>
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('About Parichay Sammelan','/about-parichay-sammelan',['title'=>'About Parichay Sammelan','class'=>($menu == 'head-office' ? 'active' : '')])); ?></li> -->
            <li><?php echo htmlspecialchars_decode($this->Html->link('ऑनलाइन पंजीकरण','/parichaypatra',['title'=>'ऑनलाइन पंजीकरण','class'=>($menu == 'parichay-online-registration' ? 'active' : '')])); ?></li>
            <li><?php echo htmlspecialchars_decode($this->Html->link('शैक्षणिक सहायता','/scholarships/apply',['title'=>'शैक्षणिक सहायता','class'=>($menu == 'parichay-online-registration' ? 'active' : '')])); ?></li>
            <!-- <li><?php //echo htmlspecialchars_decode($this->Html->link('Photo Gallery','/parichay-sammelan-photo-gallery',['title'=>'Photo Gallery','class'=>($menu == 'parichay-sammelan-photo-gallery' ? 'active' : '')])); ?></li> -->
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>उपयोगी लिंक</h4>
          <ul>
            <!-- 
            <li><?php //echo htmlspecialchars_decode($this->Html->link('Photos','/photos',['title'=>'Photos','class'=>($menu == 'photos' ? 'active' : '')])); ?></li>
            <li><?php //echo htmlspecialchars_decode($this->Html->link('Videos','/videos',['title'=>'Videos','class'=>($menu == 'videos' ? 'active' : '')])); ?></li>
            <li> -->
              <?php echo htmlspecialchars_decode($this->Html->link('मीडिया और समाचार','/media-news',['title'=>'मीडिया और समाचार','class'=>($menu == 'media-news' ? 'active' : '')])); ?> 
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('गोपनीयता नीति','/privacy',['title'=>'गोपनीयता नीति','class'=>($menu == 'privacy' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('नियम और शर्तें','/terms',['title'=>'नियम और शर्तें','class'=>($menu == 'terms' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('अक्सर पूछे जाने वाले प्रश्न','/faq',['title'=>'अक्सर पूछे जाने वाले प्रश्न','class'=>($menu == 'faq' ? 'active' : '')])); ?>
            </li>
            <li>
              <?php echo htmlspecialchars_decode($this->Html->link('संपर्क करें','/contactus',['title'=>'संपर्क करें','class'=>($menu == 'media-news' ? 'active' : '')])); ?>
            </li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
       <?php echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'','width'=>'800']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'m-l-10 d-none d-sm-inline-block'])); ?> <hr>

      <p>© <span>Copyright</span> <strong class="px-1 sitename">Paliwal Sewa Mandal</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        
      </div>
    </div>

</footer>


<!-- Ajax Model START -->
<div class="modal fade" id="ajaxModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="ajaxModalTitle"></h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="ajaxModalBody">
        <div class="text-center py-5">
          <div class="spinner-border"></div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Ajax Model END -->

