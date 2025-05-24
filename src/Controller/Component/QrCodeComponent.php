<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
// Include phpqrcode lib from vendor
require_once(ROOT.DS.'vendor'.DS.'phpqrcode'.DS.'qrlib.php');


class QrCodeComponent extends Component {  
    

    public function generate($dataToEncode, $file){        
        $dataToEncode = trim($dataToEncode);
		//$file = $dir.$dataToEncode.'.png';
        // Error correction level (L - low, M - medium, Q - quality, H - high)
        $errorCorrectionLevel = 'M';
        // Size of the QR code matrix
        $matrixPointSize = 4;        
		\QRcode::png($dataToEncode, $file, $errorCorrectionLevel, $matrixPointSize);
        return $file;
    }

    
	
}

?>