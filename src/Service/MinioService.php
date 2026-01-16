<?php
namespace App\Service;

use Aws\S3\S3Client;
use Cake\Core\Configure;

class MinioService
{
    protected S3Client $client;

    public function __construct()
    {
        $config = Configure::read('Minio');

        $this->client = new S3Client([
            'version' => 'latest',
            'region' => $config['region'],
            'endpoint' => $config['endpoint'],
            'use_path_style_endpoint' => true,
            'signature_version' => 'v4',
            'credentials' => [
                'key' => $config['accessKey'],
                'secret' => $config['secretKey'],
            ],
            
        ]);
    }

    /**
     * Upload file and return public URL
     */
    public function upload(string $bucketKey, $file, string $folder): string
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        $filename = uniqid() . '_' . preg_replace('/\s+/', '_', $file->getClientFilename());
        $path = "$folder/$filename";

        $this->client->putObject([
            'Bucket' => $bucket,
            'Key' => $path,
            'Body' => $file->getStream(),
            'ACL' => 'public-read',
            'ContentType' => $file->getClientMediaType(),
        ]);

        return Configure::read('Minio.endpoint') . "/$bucket/$path";
    }

    /**
     * Generate temporary URL for private files
     */
    public function temporaryUrl(string $bucketKey, string $path, int $minutes = 10): string
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        $cmd = $this->client->getCommand('GetObject', [
            'Bucket' => $bucket,
            'Key' => $path,
        ]);

        $request = $this->client->createPresignedRequest($cmd, "+{$minutes} minutes");

        return (string)$request->getUri();
    }
}
