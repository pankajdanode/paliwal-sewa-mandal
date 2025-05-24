<?php
namespace App\Controller\Component;

use Cake\Controller\Component;

class CommonComponent extends Component { 	
 	
 
	function uploadAttachments($dir = null, $uploadFile = null) {
		//print_r($uploadFile); exit;
		$msg = '';		
		$flag = true;
		if($uploadFile['name'] != ""){
			if(!is_dir($dir)){
				@mkdir($dir);
			}
			@chmod($dir, 0777);			
			$name = $uploadFile['name'];
			$size = $uploadFile['size'];
			if(strlen($name)){
				list($txt, $ext) = explode(".", $name);
				if($size < (1024 * 1024)){
					$actualImageName = $txt.".".$ext;
					$tmp = $uploadFile['tmp_name'];
					// echo $dir; exit;
					if(move_uploaded_file($tmp, $dir.$actualImageName)){
						$msg = $actualImageName;
					}else{
						$flag = false;
						$msg = "Upload failed";
					}
				}else{
					$flag = false;
					$msg = "Image file size max 1 MB";
				}				
			}
		}
		$data = array($flag,$msg);
		return $data;
	}
	
	// used to download file
	public function downloadFile($file = null) {
		//echo 'In downloadFile'; exit;
		if (file_exists ( $file )) {
			$fsize = filesize ( $file );
			$path_parts = pathinfo ( $file );
			$ext = strtolower ( $path_parts ["extension"] );
			switch ($ext) {
				case "pdf" :
					$ctype = "application/pdf";
					break;
				case "exe" :
					$ctype = "application/octet-stream";
					break;
				case "zip" :
					$ctype = "application/zip";
					break;
				case "doc" :
					$ctype = "application/msword";
					break;
				case "xls" :
					$ctype = "application/vnd.ms-excel";
					break;
				case "ppt" :
					$ctype = "application/vnd.ms-powerpoint";
					break;
				case "gif" :
					$ctype = "image/gif";
					break;
				case "png" :
					$ctype = "image/png";
					break;
				case "bmp" :
					$ctype = "image/bmp";
					break;
				case "jpeg" :
				case "jpg" :
					$ctype = "image/jpg";
					break;
				default :
					$ctype = "application/force-download";
			}
			 
			header ( "Pragma: public" ); // required
			header ( "Expires: 0" );
			header ( "Cache-Control: must-revalidate, post-check=0, pre-check=0" );
			header ( "Cache-Control: private", false ); // required for certain browsers
			header ( "Content-Type: $ctype" );
			header ( "Content-Disposition: attachment; filename=\"" . basename ( $file ) . "\";" );
			header ( "Content-Transfer-Encoding: binary" );
			header ( "Content-Length: " . $fsize );
			ob_clean ();
			flush ();
			readfile ( $file );
			exit ();
		}
	}
	
	// convert word to indian currency word format
	public function converttoindiancurrency($number) {
		$no = round($number);
		$decimal = round($number - ($no = floor($number)), 2) * 100;    
		$digits_length = strlen($no);    
		$i = 0;
		$str = array();
		$words = array(
			0 => '',
			1 => 'One',
			2 => 'Two',
			3 => 'Three',
			4 => 'Four',
			5 => 'Five',
			6 => 'Six',
			7 => 'Seven',
			8 => 'Eight',
			9 => 'Nine',
			10 => 'Ten',
			11 => 'Eleven',
			12 => 'Twelve',
			13 => 'Thirteen',
			14 => 'Fourteen',
			15 => 'Fifteen',
			16 => 'Sixteen',
			17 => 'Seventeen',
			18 => 'Eighteen',
			19 => 'Nineteen',
			20 => 'Twenty',
			30 => 'Thirty',
			40 => 'Forty',
			50 => 'Fifty',
			60 => 'Sixty',
			70 => 'Seventy',
			80 => 'Eighty',
			90 => 'Ninety');
		$digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore','Arab','Kharab');
		while ($i < $digits_length) {
			$divider = ($i == 2) ? 10 : 100;
			$number = floor($no % $divider);
			$no = floor($no / $divider);
			$i += $divider == 10 ? 1 : 2;
			if ($number) {
				$plural = (($counter = count($str)) && $number > 9) ? 's' : null;            
				$str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
			} else {
				$str [] = null;
			}  
		}
		
		$Rupees = implode(' ', array_reverse($str));
		$paise = ($decimal) ? "And " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])." Paise"  : '';
		return ($Rupees ? 'INR ' . $Rupees : '') . $paise . " Only";
	}

	

	public function convertnumbertoword($num = false){
		$num = str_replace(array(',', ' '), '' , trim($num));
		if(! $num) {
			return false;
		}
		$num = (int) $num;
		$words = array();
		$list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven',
			'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
		);
		$list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety', 'hundred');
		$list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion',
			'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion', 'quattuordecillion',
			'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion', 'vigintillion'
		);
		$num_length = strlen($num);
		$levels = (int) (($num_length + 2) / 3);
		$max_length = $levels * 3;
		$num = substr('00' . $num, -$max_length);
		$num_levels = str_split($num, 3);
		for ($i = 0; $i < count($num_levels); $i++) {
			$levels--;
			$hundreds = (int) ($num_levels[$i] / 100);
			$hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' hundred' . ' ' : '');
			$tens = (int) ($num_levels[$i] % 100);
			$singles = '';
			if ( $tens < 20 ) {
				$tens = ($tens ? ' ' . $list1[$tens] . ' ' : '' );
			} else {
				$tens = (int)($tens / 10);
				$tens = ' ' . $list2[$tens] . ' ';
				$singles = (int) ($num_levels[$i] % 10);
				$singles = ' ' . $list1[$singles] . ' ';
			}
			$words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] ) ) ? ' ' . $list3[$levels] . ' ' : '' );
		} //end for loop
		$commas = count($words);
		if ($commas > 1) {
			$commas = $commas - 1;
		}
		return implode(' ', $words);
	}
	
} 

?>