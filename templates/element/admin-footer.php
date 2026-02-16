<?php
 use Cake\Core\Configure;
?>


<footer id="footer" class="footer light-background">


    <div class="container copyright text-center mt-4">
       <?php //echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'','width'=>'800']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'m-l-10 d-none d-sm-inline-block'])); ?> <!-- <hr> -->

      <p>© <span>Copyright</span> <strong class="px-1 sitename">Paliwal Sewa Mandal</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        
      </div>
    </div>

</footer>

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


