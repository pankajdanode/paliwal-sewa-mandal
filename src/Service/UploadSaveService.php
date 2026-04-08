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
    public function deleteFile(int $uploadId): bool {
        $upload = $this->Uploads->get($uploadId);

        if (!$upload) {
            return false;
        }
        // Delete from MinIO/S3
        if (!empty($upload->file_name)) {            
            // Delete Old file and upload new
            $path = 'uploads/'.$upload->file_name; 
            if($this->minio->exists('paliwal', $path)) {
                $this->minio->delete('paliwal', $path);
            }
        }
        return true;
    }

    /* Update single file and delete previous files first */
    public function updateFile(int $uploadId, array $newFiles, string $model, int $foreignKey, int $userID, array $options = [], bool $replace = false){

        //print_r($newFiles); exit;
        $upload = $this->Uploads->get($uploadId);
        if (!$upload) {
            return false;
        }else{        
            $this->deleteFile($upload->id); //Used to delete previous files first
            $newFile= $newFiles[0];

            $upload->model        = $model;
            $upload->foreign_key  = $foreignKey;
            $upload->file_name    = $newFile['file_name'];
            $upload->file_path    = $newFile['file_path'];
            $upload->file_type    = $newFile['file_type'];
            $upload->file_size    = $newFile['file_size'];
            $upload->file_title   = $newFile['file_title'];
            $upload->mime_type    = $newFile['mime_type'];
            $upload->is_main      = 0;
            //$upload->is_main      = $options['is_main'] ?? ($index === 0 ? 1 : 0);
            $upload->category     = $options['category'] ?? $model;
            $upload->uploaded_by  = $userID;

            return $this->Uploads->save($upload);
        }
    }

}


?>