<?php
namespace App\Controller\Component;

use Cake\Controller\Component;

class PaypalRestApiComponent extends Component {
	
    public $paypalEnv       = PAYPAL_ENV; 
    public $paypalURL       = PAYPAL_URL;  
    public $paypalClientID  = PAYPAL_CLIENT_ID;
    private $paypalSecret   = PAYPAL_SECRET_KEY; 

    public function generateAccessToken(){
        // Step 1: Get Access Token
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->paypalURL."/v1/oauth2/token");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $this->paypalClientID.":".$this->paypalSecret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

        $result = curl_exec($ch);
        $data = json_decode($result, true);
        //print_r($data);

        if (isset($data['access_token'])) {
            $accessToken = $data['access_token'];            
            $data = json_decode($result, true); 
            return $data; 
            //return json_encode(['accessToken'=>$accessToken]);      

        } else {
            echo 'Error getting access token: ' . $data['message'];
        }

        curl_close($ch);
    }

    public function createOrder($data=[]){
        //print_r($data); exit;
        // Step 1: Get Access Token        
        $generateToken = $this->generateAccessToken();
        if (isset($generateToken['access_token'])) {
            $accessToken = $generateToken['access_token'];

            // Step 2: Create PayPal Express Checkout Token
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->paypalURL."/v1/payments/payment");
            //curl_setopt($ch, CURLOPT_URL, "$paypalURL/v1/checkout/orders");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "Authorization: Bearer $accessToken"
            ));

            $postData = json_encode(array(
                "intent" => "sale",
                "payer" => array(
                    "payment_method" => "paypal"
                ),
                "redirect_urls" => array(
                    "return_url" => $data["return_url"],
                    "cancel_url" => $data["cancel_url"]
                ),
                "transactions" => array(
                    array(
                        "amount" => array(
                            "total" => $data["total"],
                            "currency" => $data["currency"]
                        ),
                        "description" => $data["description"]
                    )
                )
            ));

            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

            $result = curl_exec($ch);
            $data = json_decode($result, true); //print_r($data); exit;

            if (isset($data['id'])) {
                $expressCheckoutToken = $data['id'];

                // Step 3: Redirect user to PayPal
                header("Location: ".$data['links'][1]['href']);
                //header("Location: https://www.sandbox.paypal.com/checkoutnow?token=$expressCheckoutToken");
                exit;
            } else {
                echo 'Error creating Express Checkout token: ' . $data['message'];
            }

        } else {
            echo $generateToken;
            //echo 'Error getting access token: ' . $data['message'];
        }

        curl_close($ch);
    }

    public function getPaymentDetails($paymentId){
        //print_r($data); exit;
        // Step 1: Get Access Token        
        $generateToken = $this->generateAccessToken();
        if (isset($generateToken['access_token'])) {
            $accessToken = $generateToken['access_token'];

            // Step 2: Create PayPal Express Checkout Token
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->paypalURL."/v1/payments/payment/".$paymentId);
            //curl_setopt($ch, CURLOPT_URL, "$paypalURL/v1/checkout/orders");
            //curl_setopt($ch, CURLOPT_GET, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "Authorization: Bearer $accessToken"
            ));

            $result = curl_exec($ch);
            $data = json_decode($result, true); //print_r($data); exit;

            if (isset($data['id'])) {
                $expressCheckoutToken = $data['id'];
                //$data = json_encode($data); 
                return $data;

                // Step 3: Redirect user to PayPal
                //header("Location: ".$data['links'][1]['href']);
                //header("Location: https://www.sandbox.paypal.com/checkoutnow?token=$expressCheckoutToken");
                //exit;
            } else {
                echo 'Error creating Express Checkout token: ' . $data['message'];
            }

        } else {
            echo $generateToken;
            //echo 'Error getting access token: ' . $data['message'];
        }

        curl_close($ch);
    }

    /* public function validate($paymentID, $paymentToken, $payerID, $productID){ 
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $this->paypalURL.'oauth2/token'); 
        curl_setopt($ch, CURLOPT_HEADER, false); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        curl_setopt($ch, CURLOPT_POST, true); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
        curl_setopt($ch, CURLOPT_USERPWD, $this->paypalClientID.":".$this->paypalSecret); 
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials"); 
        $response = curl_exec($ch); 
        curl_close($ch); 
         
        if(empty($response)){ 
            return false; 
        }else{ 
            $jsonData = json_decode($response); 
            $curl = curl_init($this->paypalURL.'payments/payment/'.$paymentID); 
            curl_setopt($curl, CURLOPT_POST, false); 
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); 
            curl_setopt($curl, CURLOPT_HEADER, false); 
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 
            curl_setopt($curl, CURLOPT_HTTPHEADER, array( 
                'Authorization: Bearer ' . $jsonData->access_token, 
                'Accept: application/json', 
                'Content-Type: application/xml' 
            )); 
            $response = curl_exec($curl); 
            curl_close($curl); 
             
            // Transaction data 
            $result = json_decode($response); 
             
            return $result; 
        } 
     
    } */ 
	
}

?>