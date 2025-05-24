<?php
namespace App\Controller\Component;

use Cake\Controller\Component;

class WatermarkComponent extends Component {

	function create($target, $wtrmrk_file, $newcopy) {
		$watermark = imagecreatefrompng($wtrmrk_file);
		imagealphablending($watermark, false);
		imagesavealpha($watermark, true);
		
		$image_type = getimagesize($target); //echo $image_type['mime']; exit; //echo $image_type; exit;
		switch(strtolower($image_type['mime'])){ //determine uploaded image type
			//Create new image from file
			case 'image/png':
				$img =  imagecreatefrompng($target);
				break;
			case 'image/gif':
				$img =  imagecreatefromgif($target);
				break;
			case 'image/jpeg': case 'image/pjpeg':
				$img = imagecreatefromjpeg($target);
				break;
			default:
				$img = false;
		}
		
		//$img = imagecreatefromjpeg($target);
		$img_w = imagesx($img);
		$img_h = imagesy($img);
		$wtrmrk_w = imagesx($watermark);
		$wtrmrk_h = imagesy($watermark);
		$dst_x = ($img_w / 2) - ($wtrmrk_w / 2); // For centering the watermark on any image
		$dst_y = ($img_h / 2) - ($wtrmrk_h / 2); // For centering the watermark on any image
		imagecopy($img, $watermark, $dst_x, $dst_y, 0, 0, $wtrmrk_w, $wtrmrk_h);
		imagejpeg($img, $newcopy, 100);
		imagedestroy($img);
		imagedestroy($watermark);
		
	}
	
}

?>