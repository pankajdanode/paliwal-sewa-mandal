<?php
namespace App\Controller\Component;

use Cake\Controller\Component;
require_once(ROOT.DS.'vendor'.DS.'stripe'.DS.'init.php');

class StripeApiComponent extends Component {	
      
    public $publicKey  = STRIPE_PULBLIC_KEY;
    private $secretKey   = STRIPE_SECRET_KEY; 
    
    function __construct(){
        \Stripe\Stripe::setApiKey($this->secretKey);
        /* \Stripe\Stripe::setVerifySslCerts(false); */
    }

    public function createCheckoutSession($data=[]){
        //\Stripe\Stripe::setApiKey($stripeSecretKey);
        header('Content-Type: application/json');
        $checkout_session = \Stripe\Checkout\Session::create([
        'line_items' => [[
            # Provide the exact Price ID (e.g. pr_1234) of the product you want to sell
            //'price' => $data['amount'],
            'quantity' => 1,
            'price_data'=> [ 
                'currency'=> $data['currency'], 
                'product_data'=>[ 
                  'name'=> $data['description'] 
                ], 
                'unit_amount'=> $data['amount']
            ]
        ]],
        'mode' => 'payment',
        'success_url' => $data['success_url'],
        'cancel_url' => $data['cancel_url'],
        ]);
        //print_r($checkout_session); exit;
        if($checkout_session->id){
            return $checkout_session;
        }else{
            echo 'Error creating Session Checkout token:';
        }        
    }

    public function retriveCheckoutSession($sessionID=null){                
        $retrieve_session = \Stripe\Checkout\Session::Retrieve($sessionID);
        try {
            //print_r($retrieve_session); 
            //echo 'Session ID: ' . $retrieve_session->id . '<br>';
            //echo 'Payment Status: ' . $retrieve_session->payment_status . '<br>';
            //exit;            
            return $retrieve_session;
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle API error
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function createOrder($data=[]){
        
        $data=\Stripe\Charge::create(array(
            "amount"=>$data['amount'],
            "currency"=>$data['currency'],
            "description"=>$data['description'],
            "source"=>$data['token'],
        ));

        return $data;
    }

    
	
}

?>