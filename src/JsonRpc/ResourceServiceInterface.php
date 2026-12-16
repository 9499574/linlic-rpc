<?php

namespace linlic\JsonRpc;

interface ResourceServiceInterface
{
    /**
     * 前端文件转机构目录
     * @param string $orgId 机构编号
     * @param string $uId 用户编号
     * @param string $module 模块名称
     * @param string $fileName 原文件名称
     * @param string $ossUrl 临时文件地址
     * @param string $videoId 媒体文件ID，处理音视频文件时必传
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'orgId' => '', // string
     *     'uId' => '', // string
     *     'module' => 'admission-center', // string
     *     'fileName' => '', // string
     *     'ossUrl' => '', // string
     *     'videoId' => '', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/AdmissionTypeServiceImpl.php:606（经 App\Integration\ResourceRpcClient::tempFileTransferBucket）; admission-center/app/Service/Implement/AdmissionPlanServiceImpl.php:843（经 App\Integration\ResourceRpcClient::tempFileTransferBucket）; admission-center/app/Service/Implement/PromoPageSettingServiceImpl.php:124（经 App\Integration\ResourceJsonRpcClient::tempFileTransferBucket） 等共66处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'message' => '文件获取失败', // string
     *     'data' => null, // mixed
     *     'resource_id' => null, // mixed
     *     'resource_endpoint' => null, // mixed
     *     'resource_url' => null, // mixed
     *     'resource_type' => null, // mixed
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/ResourceService.php；调用方读取字段: admission-center/app/Service/Implement/PromoPageSettingServiceImpl.php::imageUpload; cycle-center/app/Service/Implement/CycleBookServiceImpl.php::userInputUrlSwitch
     */
    public function tempFileTransferBucket(
        string $orgId,
        string $uId,
        string $module,
        string $fileName,
        string $ossUrl,
        string $videoId = ''
    ): array;


    /**
     * 富文本内容里面的文件迁移
     * @param string $richTextContent
     * @param string $orgId
     * @param string $uid
     * @param string $module
     * @return string
     */
    public function richTextFileMigrate(string $richTextContent,string $orgId,string $uid,string $module):string;


    /**
     * 获取文件信息
     * @param array $resource_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $resource_id = [
     *     null, // mixed
     * ]; // array<string>（含 mixed 元素）
     * 调用点: admission-center/app/Service/Implement/AdmissionInfoServiceImpl.php:162（经 App\Integration\ResourceRpcClient::getFileInfo）; admission-center/app/Service/Implement/AdmissionTypeServiceImpl.php:563（经 App\Integration\ResourceRpcClient::getFileInfo）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:472（经 App\Integration\ResourceRpcClient::getFileInfo） 等共75处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'resource_id' => null, // mixed
     *         'resource_name' => null, // mixed
     *         'resource_http_url' => null, // mixed
     *         'video_id' => null, // mixed
     *         'resource_type' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/ResourceService.php；调用方读取字段: attendance-center/app/Service/Implement/LeaveBaseService.php::formatResourceList; attendance-center/app/Resource/RevokeLeaveRecordResource.php::handleCustomResource
     */
    public function getFileInfo(array $resource_id): array;


    /**
     * 设置云盘大小
     * @param string $org_id 机构编号
     * @param int $size 大小（T）
     * @return bool
     */
    public function setSpaceSize(string $org_id,int $size):bool;


    /**
     * 已使用云盘空间大小
     * @param string $org_id 机构编号
     * @return array
     */
    public function getSpaceUseSize(string $org_id):array;

    /**
     * 处理富文本内图片地址
     * @param string $orgId 机构编号
     * @param string $uId 用户编号
     * @param string $module 模块名称
     * @param string $content 原始富文本内容字符串
     * @return array ['code' => 0, 'message' => '', 'content' => '转换后富文本内容']
     */
    public function handleRichText(string $orgId, string $uId, string $module, string $content): array;

    /**
     * base64上传
     * @param string $orgId 机构id
     * @param string $uId 用户id
     * @param string $module 模块
     * @param string $fileName 文件名
     * @param string $base64Data base64 图片数据（格式：data:image/png;base64,xxxx）
     * @param array $callback 回调 func 回调方法 params 回调参数
     * @return array
     */
    public function base64Upload(string $orgId, string $uId, string $module, string $fileName,string $base64Data,array $callback=[]):array;

    /**
     * 网络文件上传(大文件不支持)
     * @param array $urlList
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $urlList = ['']; // array<string>
     * 调用点: question-center/app/Service/Implement/OrganQuestionServiceImpl.php:6403（经 App\Integration\ResourceJsonRpcClient::networkFileUpload）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '<dynamic_key>' => null, // mixed（动态键）
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/ResourceService.php；调用方读取字段: question-center/app/Service/Implement/OrganQuestionServiceImpl.php::networkFieldUploadOssTempFile
     */
    public function networkFileUpload(array $urlList):array;
}