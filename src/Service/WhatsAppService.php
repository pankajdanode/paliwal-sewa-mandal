<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Http\Client;
use Cake\Core\Configure;

class WhatsAppService
{
    // ultramsg.com
    private string $ultramsgInstanceId;
    private string $ultramsgToken;    

    // Meta (Facebook) WhatsApp Business API v22
    private string $metaApiVersion = 'v22.0';
    private string $metaPhoneNumberId = '';
    private string $metaAccessToken = '';
    private string $metaWabaId = '';

    public function __construct()
    {
        // ultramsg.com
        $this->ultramsgInstanceId = "instance139096";
	    $this->ultramsgToken = "79xlwe7lel6bic75";

        // Meta (Facebook) WhatsApp Business API v22
        // Read from Configure or ENV. Do NOT hardcode secrets here.
        $this->metaApiVersion = (string)(Configure::read('WhatsApp.Meta.GRAPH_VERSION') ?: env('GRAPH_VERSION', $this->metaApiVersion));
        $this->metaPhoneNumberId = (string)(Configure::read('WhatsApp.Meta.PHONE_NUMBER_ID') ?: env('META_PHONE_NUMBER_ID', ''));
        $this->metaAccessToken = (string)(Configure::read('WhatsApp.Meta.ACCESS_TOKEN') ?: env('META_ACCESS_TOKEN', ''));
        $this->metaWabaId = (string)(Configure::read('WhatsApp.Meta.WABA_ID') ?: env('META_WABA_ID', ''));

        // DEV-ONLY FALLBACK: If env/config not loaded, use hardcoded credentials in debug mode
        // NOTE: Remove this fallback and rely on app_local.php or .env for production.
        if (Configure::read('debug') && ($this->metaPhoneNumberId === '' || $this->metaAccessToken === '')) {
            $this->metaApiVersion = 'v22.0';
            $this->metaWabaId = '1114370150838364';
            $this->metaPhoneNumberId = '710909575449349';
            $this->metaAccessToken = 'EAAQzJ5HXmpkBPg9hwcaqfT2dzUW8IyMpg2QYpZCbWeJ5GeTt11XxcABcIQZCVWmJ2CNB5XkVN73ZAPfhdTncnZAUfGAFkZB44HZAZA6Kwhv3UmAR58JsGG0ZBu434L49p68YdnZAgmFRFfJDxDglij8sXewcZAZCUyz2FrJv2gGv5TAWsl7KVLOnGu9FNTl1KQXBeZAwgwZDZD';
        }
    }

    // Legacy Gupshup code removed; using Meta (Facebook) Graph API and optional UltraMSG

    /* META (FACEBOOK) GRAPH API START */
    private function httpOptions(array $overrides = []): array
    {
        $opts = ['timeout' => 30];
        $proxy = Configure::read('Http.Proxy');
        if (!empty($proxy) && is_array($proxy)) {
            $opts['proxy'] = $proxy; // e.g. ['scheme'=>'http','host'=>'proxy.local','port'=>8080,'user'=>'','password'=>'']
        }
        // Merge with any call-specific overrides (headers, type, etc.)
        return $overrides + $opts;
    }
    private function sanitizeNumber(string $number): string
    {
        // Remove any non-digit chars including '+' and spaces
        return preg_replace('/\D+/', '', $number) ?? $number;
    }

    private function ensureMetaConfigured(): void
    {
        if ($this->metaPhoneNumberId === '' || $this->metaAccessToken === '') {
            throw new \RuntimeException('Meta WhatsApp API is not configured. Set META_PHONE_NUMBER_ID and META_ACCESS_TOKEN in config or environment.');
        }
    }

    public function metaSendText(string $to, string $message): array
    {
        $this->ensureMetaConfigured();
        $http = new Client();
        $url = sprintf('https://graph.facebook.com/%s/%s/messages', $this->metaApiVersion, $this->metaPhoneNumberId);
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->sanitizeNumber($to),
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $message,
            ],
        ];
        $response = $http->post($url, $payload, $this->httpOptions([
            'type' => 'json',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->metaAccessToken,
            ],
        ]));
        if ($response->isOk()) { return $response->getJson(); }
        return [
            'success' => false,
            'status' => $response->getStatusCode(),
            'body' => $response->getStringBody(),
        ];
    }

    /**
     * Create a message template in WABA
     */
    public function metaCreateTemplate(string $name, string $language, string $category, string $bodyText): array
    {
        $this->ensureMetaConfigured();
        if ($this->metaWabaId === '') {
            throw new \RuntimeException('Meta WABA ID is not configured. Set META_WABA_ID in config or environment.');
        }
        $http = new Client();
        $url = sprintf('https://graph.facebook.com/%s/%s/message_templates', $this->metaApiVersion, $this->metaWabaId);
        $payload = [
            'name' => $name,
            'language' => $language,
            'category' => strtoupper($category),
            'components' => [
                [
                    'type' => 'BODY',
                    'text' => $bodyText,
                ]
            ],
        ];
        $response = $http->post($url, $payload, [
            'type' => 'json',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->metaAccessToken,
            ],
            'timeout' => 30,
        ]);
        if ($response->isOk()) { return $response->getJson(); }
        return [
            'success' => false,
            'status' => $response->getStatusCode(),
            'body' => $response->getStringBody(),
        ];
    }

    /**
     * Delete a message template by name+language
     */
    public function metaDeleteTemplate(string $name, string $language): array
    {
        $this->ensureMetaConfigured();
        if ($this->metaWabaId === '') {
            throw new \RuntimeException('Meta WABA ID is not configured. Set META_WABA_ID in config or environment.');
        }
        $http = new Client();
        $url = sprintf('https://graph.facebook.com/%s/%s/message_templates', $this->metaApiVersion, $this->metaWabaId);
        $response = $http->delete($url, ['name' => $name, 'language' => $language], $this->httpOptions([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->metaAccessToken,
            ],
        ]));
        if ($response->isOk()) { return $response->getJson(); }
        return [
            'success' => false,
            'status' => $response->getStatusCode(),
            'body' => $response->getStringBody(),
        ];
    }

    public function metaSendTemplate(string $to, string $templateName, string $languageCode, array $components = []): array
    {
        $this->ensureMetaConfigured();
        $http = new Client();
        $url = sprintf('https://graph.facebook.com/%s/%s/messages', $this->metaApiVersion, $this->metaPhoneNumberId);
        $template = [
            'name' => $templateName,
            'language' => ['code' => $languageCode],
        ];
        if (!empty($components)) { $template['components'] = $components; }

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $this->sanitizeNumber($to),
            'type' => 'template',
            'template' => $template,
        ];
        $response = $http->post($url, $payload, [
            'type' => 'json',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->metaAccessToken,
            ],
            'timeout' => 30,
        ]);
        if ($response->isOk()) { return $response->getJson(); }
        return [
            'success' => false,
            'status' => $response->getStatusCode(),
            'body' => $response->getStringBody(),
        ];
    }

    public function metaSendBulkText(array $numbers, string $message): array
    {
        $results = [];
        foreach ($numbers as $number) {
            try {
                $results[$number] = $this->metaSendText($number, $message);
            } catch (\Throwable $e) {
                $results[$number] = ['success' => false, 'error' => $e->getMessage()];
            }
            usleep(300000); // 0.3s delay
        }
        return $results;
    }

    public function metaSendBulkTemplate(array $numbers, string $templateName, string $languageCode, array $components = []): array
    {
        $results = [];
        foreach ($numbers as $number) {
            try {
                $results[$number] = $this->metaSendTemplate($number, $templateName, $languageCode, $components);
            } catch (\Throwable $e) {
                $results[$number] = ['success' => false, 'error' => $e->getMessage()];
            }
            usleep(300000); // 0.3s delay
        }
        return $results;
    }
    /* META (FACEBOOK) GRAPH API END */

    /**
     * List approved templates for this WABA via Graph API.
     * @param int $limit
     * @param string|null $after
     * @param string|null $status Filter by status, e.g. 'APPROVED'
     * @return array
     */
    public function metaListTemplates(int $limit = 200, ?string $after = null, ?string $status = 'APPROVED'): array
    {
        $this->ensureMetaConfigured();
        if ($this->metaWabaId === '') {
            throw new \RuntimeException('Meta WABA ID is not configured. Set META_WABA_ID in config or environment.');
        }
        $http = new Client();
        $url = sprintf('https://graph.facebook.com/%s/%s/message_templates', $this->metaApiVersion, $this->metaWabaId);
        $query = [
            'limit' => $limit,
            'fields' => 'name,language,status,category',
        ];
        if ($after) { $query['after'] = $after; }
        if ($status) { $query['status'] = $status; }

        $response = $http->get($url, $query, $this->httpOptions([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->metaAccessToken,
            ],
        ]));
        if ($response->isOk()) { return $response->getJson(); }
        return [
            'success' => false,
            'status' => $response->getStatusCode(),
            'body' => $response->getStringBody(),
        ];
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
