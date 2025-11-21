<?php

namespace App\Services;

use Google\Service\Drive\Permission;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Http\MediaFileUpload;
use Illuminate\Support\Facades\Log;


    
        class GoogleDriveService
        {

    protected $service;

    public function __construct()
    {
        $client = new Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->refreshToken(config('services.google.refresh_token'));
        $this->service = new Drive($client);
    }

    public function uploadFile($file)
    {
        $fileMetadata = new DriveFile([
            'name' => time() . '_' . str_replace(' ', '_', $file->getClientOriginalName()),
            'parents' => [config('services.google.folder_id')]
        ]);

        $content = file_get_contents($file->getRealPath());
        $uploadedFile = $this->service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $file->getClientMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id,name,webViewLink,mimeType'
        ]);

        // Hacer público el archivo
        $permission = new Permission([
            'type' => 'anyone',
            'role' => 'reader',
        ]);
        $this->service->permissions->create($uploadedFile->id, $permission);

        return [
            'drive_file_id' => $uploadedFile->id,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $uploadedFile->mimeType,
            'drive_url' => $uploadedFile->webViewLink
        ];
    }

    public function deleteFile($fileId)
    {
        $this->service->files->delete($fileId);
        return true;
    }
}
