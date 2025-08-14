<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Http\Client;

class WhatsAppService
{
    // https://apps.gupshup.io/
    private string $apiKey;
    private string $sourceNumber;
    private string $appName;

    // ultramsg.com
    private string $ultramsgInstanceId;
    private string $ultramsgToken;    

    public function __construct()
    {
        // https://apps.gupshup.io/ 
        $this->apiKey = 'sk_b8dddf9b88454b17a79b29fc798cd45e';
        $this->sourceNumber = '918668929280'; // Without +, e.g. 919876543210
        $this->appName = 'PaliwalSewaMandal';

        // ultramsg.com
        $this->ultramsgInstanceId = "instance139096";
	    $this->ultramsgToken = "79xlwe7lel6bic75";
    }

    public function sendMessage(string $to, string $message): array
    {
        $http = new Client();
        $url = 'https://api.gupshup.io/sm/api/v1/msg';

        $data = [
            'channel' => 'whatsapp',
            'source' => $this->sourceNumber,
            'destination' => $to,
            'message' => json_encode([
                'type' => 'text',
                'text' => $message
            ]),
            'src.name' => $this->appName
        ];

        $response = $http->post($url, $data, [
            'headers' => [
                'apikey' => $this->apiKey
            ]
        ]);

        return $response->getJson();
    }

    public function sendBulk(array $numbers, string $message): array{
        $results = [];
        foreach ($numbers as $number) {
            $results[$number] = $this->sendMessage($number, $message);
            usleep(300000); // 0.3s delay to avoid hitting rate limits
        }
        return $results;
    }

    /* Ultra MSG START */
    public function ultramsg(array $numbers, string $message): array{
		$instanceId = $this->ultramsgInstanceId;
		$token = $this->ultramsgToken;
        //$instanceId = "instance139096";
	    //$instanceId = "79xlwe7lel6bic75";

		foreach ($numbers as $number) {
			$data = [
				"to" => $number,
				"body" => $message
			];

			$url = "https://api.ultramsg.com/$instanceId/messages/chat?token=$token";

			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/x-www-form-urlencoded"]);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
			$response = curl_exec($ch);
			curl_close($ch);

			echo "Sent to $number: $response\n";
		}
		exit;
	}

    /* Ultra MSG END */
}
