<?php 
//$session = $this->request->session();
//$userData = $session->read('User'); //print_r($userData); exit;
$headmenu = '';
if(isset($this->request->params['headmenu']) && $this->request->params['headmenu'] !=''){
    $headmenu = $this->request->params['headmenu'];
}
?>
<style type="text/css">

#profile-main .pm-body {
    padding-left: 0px !important;
}
</style>

<ul class="tab-nav tn-justified">
    <li class="<?php echo (isset($headmenu) && $headmenu =='aboutme' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-account-circle"></i> About','/users/aboutme/',['title'=>'About'])); ?></li>
    <li class="<?php echo (isset($headmenu) && $headmenu =='business' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-time"></i> Business','/users/business/',['title'=>'Business'])); ?></li>
    <li class="<?php echo (isset($headmenu) && $headmenu =='interests' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-collection-folder-image"></i> Interests','/users/interests/',['title'=>'Interests'])); ?></li>
    <li class="<?php echo (isset($headmenu) && $headmenu =='photos' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-collection-folder-image"></i> Photos','/users/photos/',['title'=>'Photos'])); ?></li>
    <li class="<?php echo (isset($headmenu) && $headmenu =='videos' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-play-circle"></i> Videos','/users/videos/',['title'=>'Videos'])); ?></li>
    <li class="<?php echo (isset($headmenu) && $headmenu =='settings' ? 'active' : '');?> waves-effect"><?php echo htmlspecialchars_decode($this->Html->link('<i class="zmdi zmdi-settings"></i> Settings','/users/settings/',['title'=>'Settings'])); ?></li>
    
</ul>