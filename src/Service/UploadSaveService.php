<?php 

namespace App\Service;

use Cake\ORM\TableRegistry;

class UploadSaveService
{
    protected $Uploads;
    protected $minio;

    public function __construct()
    {
        $this->Uploads = TableRegistry::getTableLocator()->get('Uploads');
        $this->minio = new MinioService();
    }

    /**
     * Save new files
     */
    public function saveFiles(array $savedFiles, string $model, int $foreignKey, int $userID, array $options = [])
    {
        foreach ($savedFiles as $index => $file) {

            $upload = $this->Uploads->newEmptyEntity();

            $upload->model        = $model;
            $upload->foreign_key  = $foreignKey;
            $upload->file_name    = $file['file_name'];
            $upload->file_path    = $file['file_path'];
            $upload->file_type    = $file['file_type'];
            $upload->file_size    = $file['file_size'];
            $upload->file_title   = $file['file_title'];
            $upload->mime_type    = $file['mime_type'];
            $upload->is_main      = 0;
            //$upload->is_main      = $options['is_main'] ?? ($index === 0 ? 1 : 0);
            $upload->category     = $options['category'] ?? $model;
            $upload->uploaded_by  = $userID;

            $this->Uploads->save($upload);
        }
    }

    /**
     * Delete file (DB + MinIO)
     */
    public function deleteFile(int $uploadId): bool
    {
        $upload = $this->Uploads->get($uploadId);

        if (!$upload) {
            return false;
        }

        // Delete from MinIO/S3
        if (!empty($upload->file_path)) {
            $this->minio->delete($upload->file_path);
        }
        return true;

        // Delete from DB
        //return $this->Uploads->delete($upload);
    }

    /**
     * Delete all files by model + foreign key
     */
    public function deleteByModel(string $model, int $foreignKey): void
    {
        $files = $this->Uploads->find()
            ->where([
                'model' => $model,
                'foreign_key' => $foreignKey
            ])
            ->all();

        foreach ($files as $file) {
            $this->deleteFile($file->id);
        }
    }

    /**
     * Update files (Replace OR Add)
     */
    public function updateFiles(
        array $newFiles,
        string $model,
        int $foreignKey,
        int $userID,
        array $options = [],
        bool $replace = false
    ) {
        // If replace = true → delete old files first
        if ($replace) {
            $this->deleteByModel($model, $foreignKey);
        }

        // Save new files
        if (!empty($newFiles)) {
            $this->saveFiles($newFiles, $model, $foreignKey, $userID, $options);
        }
    }
}


?>