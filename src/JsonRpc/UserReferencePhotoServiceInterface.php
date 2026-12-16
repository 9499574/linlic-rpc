<?php

namespace linlic\JsonRpc;

interface UserReferencePhotoServiceInterface
{
    /**
     * 用户管理，用户列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params): array;

    /**
     * 用户基准照片上传接口
     * @param array $params
     * @return int 0-成功，1-失败
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'certifyId' => 'string', // string
     *     'org_id' => '', // string
     *     'uid' => '', // string
     * ];
     * 调用点: exam_center/app/Service/Implement/FaceLiveDelectionServiceImpl.php:39（经 App\Integration\UserReferencePhotoJsonRpcClient::addReferencePhoto）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 0; // int
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserReferencePhotoService.php
     */
    public function addReferencePhoto(array $params): int;
}