<?php

namespace linlic\JsonRpc;

interface OssUploadFileServiceInterface
{
    /**
     * 上传文件到OSS临时存储
     * @param string $fileName
     * @param string $fileContentRedisKey
     * @return array
     */
    public function uploadFileTempRedis(string $fileName,string $fileContentRedisKey):array;
}