<?php
namespace App\Controller\Component;

use Cake\Controller\Component;

class EncodeDecodeComponent extends Component {
 	//const SALT = 'SDF$50ne91#8s&QcT';
	/* public function base64_url_encode($input) {
		return strtr(base64_encode($input), '+/=', '-_,');
		//return strtr(base64_encode($input.self::SALTSEC), '+/=', '-_,');
		//return rtrim(strtr(base64_encode($input.SALTID), '+/', '-_'), '=');
	}
	
	public function base64_url_decode($input) {
		//return base64_decode(strtr($input, '-_,', '+/='));
		//$decrypted_id_raw = base64_decode(strtr($input, '-_,', '+/='));
		$decrypted_id_raw = base64_decode(str_pad(strtr($input, '-_', '+/'), strlen($input) % 4, '=', STR_PAD_RIGHT));
		//$decrypted_id = preg_replace(sprintf('/%s/', SALTID), '', $decrypted_id_raw); 
		return $decrypted_id;
	} */
	
	
	var $skey = SALTID; // you can change it
	
	public  function safe_b64encode($string) {
		$data = base64_encode($string);
		$data = str_replace(array('+','/','='),array('-','_',''),$data);
		return $data;
	}
	
	public function safe_b64decode($string) {
		$data = str_replace(array('-','_'),array('+','/'),$string);
		$mod4 = strlen($data) % 4;
		if ($mod4) {
			$data .= substr('====', $mod4);
		}
		return base64_decode($data);
	}
	
	public  function encode($value){
		if(!$value){return false;}
		$text = $value;
		$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
		$iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
		$crypttext = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->skey, $text, MCRYPT_MODE_ECB, $iv);
		return trim($this->safe_b64encode($crypttext));
	}
	
	public function decode($value){
		if(!$value){return false;}
		$crypttext = $this->safe_b64decode($value);
		$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
		$iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
		$decrypttext = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->skey, $crypttext, MCRYPT_MODE_ECB, $iv);
		return trim($decrypttext);
	}
	
	
} 

?>