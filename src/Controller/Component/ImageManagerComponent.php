<?php
namespace App\Controller\Component;

use Cake\Controller\Component;

class ImageManagerComponent extends Component {

	/* Used to create thumbnail 
		@param :: $image (string) :: original image Path
		@param :: $newWidth (int) :: New required width 
		@param :: $newHeight (int) :: New required height
		@param :: $destFile (string) :: destination file path
		@param :: $quality (int) :: image quality parameter
	*/

	function createThumbnail($image,$newWidth,$newHeight,$destFile,$quality) {
		$ret=array();
		$err=false;
		$h = getimagesize($image);
		// specs for resource image
		if(trim($image)!='') {
			
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
				
			if( ($newWidth=='') || ($newHeight=='') ){
				$newWidth=$srcWidth;
				$newHeight=$srcHeight;
			}
			$ratioWidth = ($srcWidth / $newWidth);
			$ratioHeight = ($srcHeight / $newHeight);
			if( $ratioWidth < $ratioHeight){
				$destWidth = $srcWidth/$ratioHeight;
				$destHeight = $newHeight;
			}else{
				$destWidth = $newWidth;
				$destHeight = $srcHeight/$ratioWidth;
			}
				
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($destWidth, $destHeight); // created thumbnail reference
			
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $destWidth, $destHeight, $srcWidth, $srcHeight);
			
			switch($srcType) {
				case 1:
					imagegif($dest,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest,$destFile,$quality);
					break;
				case 3:
					imagepng($dest,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}

	/* Used to create cropped thumbnail 
		@param :: $image (string) :: original image Path
		@param :: $newWidth (int) :: New required width 
		@param :: $newHeight (int) :: New required height
		@param :: $destFile (string) :: destination file path
		@param :: $quality (int) :: image quality parameter	
	*/

	function createCropedThumbnail($image,$newWidth,$newHeight,$destFile,$quality) {
		///print_r($watermark_png_file); exit;
		//print_r($destFile);
		//print_r($quality);
		//print_r($newWidth); 
		//print_r($newHeight); exit;
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
		
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
			$aspectRatio=$srcWidth/$srcHeight;
			if($aspectRatio>=$ratio) {
				$thumbWidth=($newHeight*$aspectRatio);
				$thumbHeight=$newHeight;
			}
			else {
				$thumbWidth=$newWidth;
				$thumbHeight=($newWidth/$aspectRatio);
			}
				
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $newWidth, $newHeight, $newWidth, $newHeight);
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	
	function createCropedWatermarkThumbnail($image,$newWidth,$newHeight,$destFile,$quality) {       
		//$watermark_png_file = SERVER_HOST.'/'.SERVER_SUBFOLDER.'webroot/img/watermark/water2.png';
		$watermark_png_file = WWW_ROOT.'img/watermark/water2.png';
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
	     switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
			
			$aspectRatio=$srcWidth/$srcHeight;
			if($aspectRatio>=$ratio) {
				$thumbWidth=($newHeight*$aspectRatio);
				$thumbHeight=$newHeight;
			}
			else {
				$thumbWidth=$newWidth;
				$thumbHeight=($newWidth/$aspectRatio);
			}
	       switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
		    imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			if(imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $newWidth, $newHeight, $newWidth, $newHeight))
			{ 
			/////	if($newWidth = 300){
				$watermark_left = ($newWidth)-(270); //watermark left
				$watermark_bottom = ($newHeight)-(50); //watermark bottom
				$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 270, 50); 
			}
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	
	function createCropedWatermark956824($image,$newWidth,$newHeight,$destFile,$quality) {
		//$watermark_png_file = SERVER_HOST.SERVER_SUBFOLDER.'webroot/img/watermark/water2.png';
		$watermark_png_file = WWW_ROOT.'img/watermark/water2.png';
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
				
			$aspectRatio=$srcWidth/$srcHeight;
			if($aspectRatio>=$ratio) {
				$thumbWidth=($newHeight*$aspectRatio);
				$thumbHeight=$newHeight;
			}
			else {
				$thumbWidth=$newWidth;
				$thumbHeight=($newWidth/$aspectRatio);
			}
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			if(imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $newWidth, $newHeight, $newWidth, $newHeight))
			{
				/////	if($newWidth = 300){
				$watermark_left = ($newWidth)-(270); //watermark left
				$watermark_bottom = ($newHeight)-(50); //watermark bottom
				$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 270, 50); //merge image
				///imagejpeg($new_canvas, $dirTemp.'/'.$filename , 90);
				// 				}
				// 				else {
					
				// 					$watermark_left = ($newWidth)-(10); //watermark left
				// 					print_r($watermark_left); exit;
				// 					$watermark_bottom = ($newHeight)-(10); //watermark bottom
				// 					$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				// 					imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 10, 10); //merge image
					
				// 				}
			}
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	function createCropedWatermark513393($image,$newWidth,$newHeight,$destFile,$quality) {
		//$watermark_png_file = SERVER_HOST.SERVER_SUBFOLDER.'webroot/img/watermark/water2.png';
		$watermark_png_file = WWW_ROOT.'img/watermark/water2.png';
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
	
			$aspectRatio=$srcWidth/$srcHeight;
			if($aspectRatio>=$ratio) {
				$thumbWidth=($newHeight*$aspectRatio);
				$thumbHeight=$newHeight;
			}
			else {
				$thumbWidth=$newWidth;
				$thumbHeight=($newWidth/$aspectRatio);
			}
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			if(imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $newWidth, $newHeight, $newWidth, $newHeight))
			{
				/////	if($newWidth = 300){
				$watermark_left = ($newWidth)-(270); //watermark left
				$watermark_bottom = ($newHeight)-(50); //watermark bottom
				$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 270, 50); //merge image
				///imagejpeg($new_canvas, $dirTemp.'/'.$filename , 90);
				// 				}
				// 				else {
					
				// 					$watermark_left = ($newWidth)-(10); //watermark left
				// 					print_r($watermark_left); exit;
				// 					$watermark_bottom = ($newHeight)-(10); //watermark bottom
				// 					$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				// 					imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 10, 10); //merge image
					
				// 				}
			}
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	function createCropedWatermarkThumbnail100($image,$newWidth,$newHeight,$destFile,$quality) {
		//$watermark_png_file = SERVER_HOST.SERVER_SUBFOLDER.'webroot/img/watermark/water1.png';
		$watermark_png_file = WWW_ROOT.'img/watermark/water1.png';
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
				
			$aspectRatio=$srcWidth/$srcHeight;
			if($aspectRatio>=$ratio) {
				$thumbWidth=($newHeight*$aspectRatio);
				$thumbHeight=$newHeight;
			}
			else {
				$thumbWidth=$newWidth;
				$thumbHeight=($newWidth/$aspectRatio);
			}
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			
		if(imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $newWidth, $newHeight, $newWidth, $newHeight))
			{ 
		        $watermark_left = ($newWidth)-(50); //watermark left
				$watermark_bottom = ($newHeight)-(15); //watermark bottom
				$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 300, 100); //merge image
			}
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	
	function createWatermarkorignal($image,$destFile,$quality) {
	//$watermark_png_file = SERVER_HOST.SERVER_SUBFOLDER.'webroot/img/watermark/water2.png';
	$watermark_png_file = WWW_ROOT.'img/watermark/water2.png';
	 $ret=array();
		$err=false;
		$h = getimagesize($image); // specs for resource image
		//print_r($h); exit;
		if(trim($image)!='') {
	
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			
			$thumbWidth=$h[0];
			$thumbHeight=$h[1];
			$srcWidth = $h[0];
			$srcHeight = $h[1];
			$srcType = $h[2];
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
				
			$dest = imagecreatetruecolor($thumbWidth, $thumbHeight); // created thumbnail reference
			imagecopyresampled($dest, $src, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $srcWidth, $srcHeight);
			$dest2 = imagecreatetruecolor($thumbWidth, $thumbHeight); // created croped thumbnail reference
			if(imagecopyresampled($dest2, $dest, 0, 0, 0, 0, $thumbWidth, $thumbHeight, $thumbWidth, $thumbHeight))
			{
				$watermark_left = ($thumbWidth)-(280); //watermark left
				$watermark_bottom = ($thumbHeight)-(50); //watermark bottom
				$watermark = imagecreatefrompng($watermark_png_file); //watermark image
				imagecopy($dest2, $watermark, $watermark_left, $watermark_bottom, 0, 0, 280, 50); //merge image
				///imagejpeg($new_canvas, $dirTemp.'/'.$filename , 90);
			}
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}
	
	/* Used to create cropped thumbnail of src with respect to passed coordinate
		@param :: $image (string) :: original image Path
		@param :: $newWidth (int) :: New required width 
		@param :: $newHeight (int) :: New required height
		@param :: $destFile (string) :: destination file path
		@param :: $quality (int) :: image quality parameter
		@param :: $srcWidth (int) & $srcHeight :: src cropped image width and height
		@param :: $x & $y :: src cropped image x and y coordinate
	*/
    
	
	
	
	
	
	
	
	
	function createCropedThumbnailByxy($image,$newWidth,$newHeight,$destFile,$quality,$srcWidth,$srcHeight,$x,$y) {
		$ret=array();
		$err=false;
		$ratio=$newWidth/$newHeight;
		$h = getimagesize($image); // specs for resource image
		if(trim($image)!='') {
		
			switch($h[2]) {
				case 1:
				case 2:
				case 3:
					break;
				default:
					$err=true;
					$ret[0]=false;
					$ret[1]='Only image files of type JPG,PNG or GIF are allowed';
			}
		}
		else {
			$err=true;
			$ret[0]=false;
			$ret[1]='No filename specified';
		}
		if($err) {
			return $ret;
		}
		else {
			
			$srcType = $h[2];
			switch($srcType) {
				case 1:
					$src=imagecreatefromgif($image);
					break;
				case 2:
					$src=imagecreatefromjpeg($image);
					break;
				case 3:
					$src=imagecreatefrompng($image);
					break;
			}
			$dest2 = imagecreatetruecolor($newWidth, $newHeight); // created croped thumbnail reference
			imagecopyresampled($dest2, $src, 0, 0, $x, $y, $newWidth, $newHeight, $srcWidth, $srcHeight);
			switch($srcType) {
				case 1:
					imagegif($dest2,$destFile,$quality);
					break;
				case 2:
					imagejpeg($dest2,$destFile,$quality);
					break;
				case 3:
					imagepng($dest2,$destFile);
					break;
			}
			imagedestroy($src);
			imagedestroy($dest2);
			$ret[0]=true;
			$ret[1]='Success';
			return $ret;
		}
	}


	
	
	// used to upload images
	function uploadImage($dir = null, $imageFile = null) {
		$msg = '';
		// $this->autoRender = false;
		$flag = true;
		if ($imageFile ['name'] != "") {
			if (! is_dir ( $dir )) {
				@mkdir ( $dir );
			}
			@chmod ( $dir, 0777 );
			$valid_formats = array ("jpg","JPG","png","PNG","gif","GIF","bmp","BMP","jpeg","JPEG");
			$name = $imageFile ['name'];
			$size = $imageFile ['size'];
			if (strlen ( $name )) {
				list ( $txt, $ext ) = explode ( ".", $name );
				if (in_array ( $ext, $valid_formats )) {
					if ($size < (1024 * 1024)) {
						$actual_image_name = time().$this->randomPrefix(8).".".$ext;
						$tmp = $imageFile ['tmp_name'];
						// echo $dir; exit;
						if (move_uploaded_file ( $tmp, $dir . $actual_image_name )) {
								
							$msg = $actual_image_name;
						} else {
							$flag = false;
							$msg = "Upload failed";
						}
					} else {
						$flag = false;
						$msg = "Image file size max 1 MB";
					}
				} else {
					$flag = false;
					$msg = "Invalid file format";
				}
			}
		}
		$data = array (
				$flag,
				$msg
		);
		return $data;
	}

	/* used to create random number */
    public function randomPrefix($length) {
    	$random = "";    	
    	$data = "AbcDE123IJKLMN67QRSTUVWXYZ";
    	$data .= "aBCdefghijklmn123opq45rs67tuv89wxyz";
    	$data .= "0FGH45OP89";
    	$data .= srand((double)microtime()*1000000);
    	for($i = 0; $i < $length; $i ++) {
    		$random .= substr ( $data, (rand () % (strlen ( $data ))), 1 );
    	}
    	return $random;
    }

}  // class ends