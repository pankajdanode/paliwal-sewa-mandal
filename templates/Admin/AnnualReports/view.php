<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();

//print_r($annualReport);
//echo $annualReport->uploads[0]->file_path;

?>

<iframe src="<?php echo $annualReport->uploads[0]->file_path;?>" width="100%" height="600px">
</iframe>








