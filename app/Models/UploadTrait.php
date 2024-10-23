<?php

namespace App\Models;

use App\Libraries\Entity;

trait UploadTrait
{
    protected array $tempGarbageFiles = [];

    protected function initialize(): void
    {
        if (property_exists($this, 'afterInsert')) {
            $this->afterInsert[] = 'uploadFiles';
        }
        if (property_exists($this, 'afterInsertBatch')) {
            $this->afterInsertBatch[] = 'uploadFiles';
        }
        if (property_exists($this, 'beforeUpdate')) {
            $this->beforeUpdate[] = 'setGarbageFiles';
        }
        if (property_exists($this, 'afterUpdate')) {
            $this->afterUpdate[] = 'uploadFiles';
            $this->afterUpdate[] = 'deleteFiles';
        }
        if (property_exists($this, 'beforeUpdateBatch')) {
            $this->beforeUpdateBatch[] = 'setGarbageFiles';
        }
        if (property_exists($this, 'afterUpdateBatch')) {
            $this->afterUpdateBatch[] = 'uploadFiles';
            $this->afterUpdateBatch[] = 'deleteFiles';
        }
        if (property_exists($this, 'beforeDelete')) {
            $this->beforeDelete[] = 'setGarbageFiles';
        }
        if (property_exists($this, 'afterDelete')) {
            $this->afterDelete[] = 'deleteFiles';
        }
        if (method_exists(static::class, 'initialize')) {
            parent::initialize();
        }
    }

    protected function setGarbageFiles($eventData): array
    {
        if (empty($eventData['id']) or empty($eventData['data'])) {
            return $eventData;
        }
        if (!method_exists($this, 'find')) {
            return $eventData;
        }
        foreach ($this->find($eventData['id']) as $entity) {
            if (!$entity instanceof Entity) {
                continue;
            }
            foreach ($entity->toRawArray() as $key => $value) {
                if (!array_key_exists($key, $eventData['data'])) {
                    continue;
                }
                if (is_null($uploadPath = $entity->getUploadPath($key))) {
                    continue;
                }
                if (is_file($uploadPath . $value)) {
                    $this->tempGarbageFiles[$key] = $uploadPath . $value;
                }
            }
        }
        return $eventData;
    }

    protected function uploadFiles($eventData)
    {
        if (empty($eventData['result']) or empty($eventData['data'])) {
            return $eventData;
        }
        if (!property_exists($this, 'tempReturnType')) {
            return $eventData;
        }
        if (!class_exists($this->tempReturnType)) {
            return $eventData;
        }
        $entity = new $this->tempReturnType;
        foreach (request()->getFiles() as $key => $file) {
            if (!array_key_exists($key, $eventData['data'])) {
                continue;
            }
            if (is_null($uploadPath = $entity->getUploadPath($key))) {
                continue;
            }
            if ($file->isFile() and !$file->hasMoved() and !$file->getError()) {
                $file->move($uploadPath, $eventData['data'][$key]);
            }
        }
        return $eventData;
    }

    protected function deleteFiles($eventData)
    {
        if (empty($eventData['result']) or empty($eventData['data'])) {
            return $eventData;
        }
        foreach ($this->tempGarbageFiles as $key => $file) {
            if (!is_file($file)) {
                continue;
            }
            if (!array_key_exists($key, $eventData['data'])) {
                continue;
            }
            if ((pathinfo($file)['basename'] ?? null) === $eventData['data'][$key]) {
                continue;
            }
            unlink($file);
            unset($this->tempGarbageFiles[$key]);
        }
        return $eventData;
    }
}
