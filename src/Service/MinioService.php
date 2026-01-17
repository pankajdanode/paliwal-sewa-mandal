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
            'region'  => $config['region'],
            'endpoint' => $config['endpoint'],     // ONLY FOR UPLOAD
            'use_path_style_endpoint' => true,
            'signature_version' => 'v4',
            'credentials' => [
                'key'    => $config['accessKey'],
                'secret' => $config['secretKey'],
            ],
        ]);
    }

    /* Upload file and return PUBLIC URL */
    public function upload(string $bucketKey, $file, string $folder): string
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");
        $clientfilename = $file->getClientFilename();
        //$filename = uniqid() . '_' . preg_replace('/\s+/', '_', $file->getClientFilename());
        $extension = strtolower(pathinfo($clientfilename, PATHINFO_EXTENSION)); //echo $extension.'<br>';
        $filename = bin2hex(random_bytes(16)).'.'.$extension;
        $path = trim($folder, '/') . '/' . $filename;
        $this->client->putObject([
            'Bucket'      => $bucket,
            'Key'         => $path,
            'Body'        => $file->getStream(),
            'ACL'         => 'public-read',
            'ContentType' => $file->getClientMediaType(),
        ]);
        // CORRECT PUBLIC URL
        $publicBase = rtrim(Configure::read('Minio.public_url'), '/');

        return $publicBase . "/$bucket/$path";
    }

    /* Generate temporary URL for private files */
    public function temporaryUrl(string $bucketKey, string $path, int $minutes = 10): string
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        $cmd = $this->client->getCommand('GetObject', [
            'Bucket' => $bucket,
            'Key'    => $path,
        ]);

        $request = $this->client->createPresignedRequest($cmd, "+{$minutes} minutes");

        return (string) $request->getUri();
    }

    /* Check if object exists */
    public function exists(string $bucketKey, string $path): bool
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        try {
            $this->client->headObject([
                'Bucket' => $bucket,
                'Key'    => $path,
            ]);

            return true;

        } catch (\Aws\S3\Exception\S3Exception $e) {
            return false;
        }
    }

    /* Delete a single object */
    public function delete(string $bucketKey, string $path): bool
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        try {
            $this->client->deleteObject([
                'Bucket' => $bucket,
                'Key'    => $path,
            ]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /* Check if folder (prefix) exists */
    public function folderExists(string $bucketKey, string $folder): bool
    {
        $bucket = Configure::read("Minio.buckets.$bucketKey");

        $prefix = rtrim($folder, '/') . '/';

        $result = $this->client->listObjects([
            'Bucket'  => $bucket,
            'Prefix'  => $prefix,
            'MaxKeys' => 1,
        ]);

        return !empty($result['Contents']);
    }

    /* Delete folder if folder(prefix) exists */
    public function deleteFolderIfExists(string $bucketKey, string $folder): array
    {
        if (!$this->folderExists($bucketKey, $folder)) {
            return [
                'status' => false,
                'message' => 'Folder not found',
            ];
        }

        $bucket = Configure::read("Minio.buckets.$bucketKey");

        $objects = $this->client->listObjects([
            'Bucket' => $bucket,
            'Prefix' => rtrim($folder, '/') . '/',
        ]);

        foreach ($objects['Contents'] as $object) {
            $this->client->deleteObject([
                'Bucket' => $bucket,
                'Key'    => $object['Key'],
            ]);
        }

        return [
            'status' => true,
            'message' => 'Folder deleted successfully',
        ];
    }



}

?>