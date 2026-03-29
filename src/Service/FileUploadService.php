<?php 
namespace App\Service;

use Laminas\Diactoros\UploadedFile;

class FileUploadService
{
    protected $minio;

    public function __construct()
    {
        $this->minio = new MinioService(); // your existing service
    }

    /**
     * Handles single OR multiple file uploads
     */
    public function upload($files, string $bucket = 'paliwal', string $folder = 'Uploads'): array
    {
        // Convert single file to array
        if ($files instanceof UploadedFile) {
            $files = [$files];
        }

        if (!is_array($files)) {
            return [];
        }

        $savedFiles = [];

        foreach ($files as $file) {

            if ($file instanceof UploadedFile && $file->getError() === UPLOAD_ERR_OK) {

                $filePath = $this->minio->upload($bucket, $file, $folder);

                $originalName = $file->getClientFilename();
                $fileName = basename($filePath);
                $fileType = $file->getClientMediaType();
                $fileSize = $file->getSize();
                $fileTitle = pathinfo($originalName, PATHINFO_FILENAME);

                // File Type Validation
                $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!in_array($fileType, $allowedTypes)) {
                    continue;
                }

                // File Size Limit (1MB)
                if ($fileSize > 1 * 1024 * 1024) {
                    continue;
                }

                $savedFiles[] = [
                    'file_name'   => $fileName,
                    'file_path'   => $filePath,
                    'file_type'   => $fileType,
                    'file_size'   => $fileSize,
                    'file_title'  => $fileTitle,
                    'mime_type'   => $fileType
                ];
            }
        }

        return $savedFiles;
    }
}


?>