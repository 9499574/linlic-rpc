<?php

namespace linlic\JsonRpc;

interface CertificateTemplateServiceInterface
{
    /**
     * 模块字段
     * @param array $params
     * @return array
     */
    public function fields(array $params):array;


    /**
     * 机构设置
     * @param array $params
     * @return array
     */
    public function orgSet(array $params):array;

    /**
     * 菜单配置
     * @param array $params
     * @return array
     */
    public function menuConf(array $params):array;

    /**
     * 获取模板列表
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => '', // string
     *     'menu_id' => 'string', // string
     * ];
     * 调用点: admission-center/app/JsonRpc/AdmissionPlanService.php:255（经 App\Integration\CertificateTemplateJsonRpcClient::getTemplateList）; admission-center/app/JsonRpc/AdmissionPlanService.php:265（经 App\Integration\CertificateTemplateJsonRpcClient::getTemplateList）; admission-center/app/Service/Implement/EnrollMenuConf.php:72（经 App\Integration\CertificateTemplateJsonRpcClient::getTemplateList） 等共14处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'label' => null, // mixed
     *         'value' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateTemplateService.php; resource-center/app/Service/Implement/CertificateTemplateServiceImpl.php
     */
    public function getTemplateList(array $params):array;

    /**
     * 获取模板预览图片
     * @param int $templateId
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $templateId = 0; // int
     * 调用点: mooc-center/app/Service/Implement/CourseDetailServiceImpl.php:1221（经 App\Integration\CertificateTemplateJsonRpcClient::getTemplatePreviewImage）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = ''; // string
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateTemplateService.php; resource-center/app/Service/Implement/CertificateTemplateServiceImpl.php; resource-center/app/JsonRpc/ResourceService.php
     */
    public function getTemplatePreviewImage(int $templateId):string;

    /**
     * 获取模板具体内容
     * @param int $templateId
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $templateId = 0; // int
     * 调用点: user-center/app/JsonRpc/UserCertificateService.php:39（经 App\Integration\CertificateTemplateJsonRpcClient::getTemplateContent）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'widgetList' => null, // mixed
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateTemplateService.php; resource-center/app/Service/Implement/CertificateTemplateServiceImpl.php；调用方读取字段: user-center/app/JsonRpc/UserCertificateService.php::details
     */
    public function getTemplateContent(int $templateId):array;
}