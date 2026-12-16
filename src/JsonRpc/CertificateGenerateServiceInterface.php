<?php

namespace linlic\JsonRpc;

interface CertificateGenerateServiceInterface
{
    public function getFields(array $params):array;

    public function getConf(array $params):array;

    /**
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $generate_template_id = ''; // string
     * 调用点: user-center/app/Integration/SelectUserServiceClient.php:195（经 App\Integration\CertificateGenerateJsonRpcClient::generateTemplateIdGetRpcParams）; user-center/app/Service/Implement/SelectUserCustomFilterImpl.php:38（经 App\Integration\CertificateGenerateJsonRpcClient::generateTemplateIdGetRpcParams）; user-center/app/Service/Implement/SelectUserCustomDataImpl.php:32（经 App\Integration\CertificateGenerateJsonRpcClient::generateTemplateIdGetRpcParams）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'menu_id' => null, // mixed
     *     'system_id' => null, // mixed
     *     'detail_rpc' => null, // mixed
     *     'list_rpc' => null, // mixed
     *     'rule_rpc' => null, // mixed
     *     'user_rpc' => null, // mixed
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateGenerateService.php; resource-center/app/Service/Implement/CertificateGenerateServiceImpl.php
     */
    public function generateTemplateIdGetRpcParams(string $generate_template_id):array;

    /**
     * 生成证书
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'reliance_menu_id' => ['0'], // array<string>
     *     'generate_title' => '', // string
     *     'generate_template_id' => '', // string
     *     'business_id' => '', // string
     *     'generate_uid' => [''], // array<string>
     *     'generate_date' => ['1970-01-01', '2099-12-31'], // array<string>
     *     'download_center' => true, // bool
     *     'created_by' => 'string', // string
     * ];
     * 调用点: admission-center/app/Service/Implement/EnrollServiceImpl.php:843（经 App\Integration\CertificateTemplateJsonRpcClient::generateCertificate）; admission-center/app/Service/Implement/AdmissionManageServiceImpl.php:1019（经 App\Integration\CertificateTemplateJsonRpcClient::generateCertificate）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:925（经 App\Integration\CertificateTemplateJsonRpcClient::generateCertificate） 等共10处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'certificate_id' => null, // mixed
     *         'uid' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateGenerateService.php; resource-center/app/Service/Implement/CertificateGenerateServiceImpl.php; resource-center/app/Service/Implement/CertificateServiceImpl.php；调用方读取字段: attendance-center/app/Service/Implement/LeaveRecordServiceImpl.php::generateCertificate; cycle-center/app/Service/Implement/GradTaskServiceImpl.php::genGradCert
     */
    public function generateCertificate(array $params):array;

    /**
     * 获取用户证书
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'certificate_id' => [], // array
     * ];
     * 调用点: admission-center/app/Service/Implement/SignUpServiceImpl.php:932（经 App\Integration\CertificateTemplateJsonRpcClient::getUserCertificate）; admission-center/app/Service/Implement/SignUpServiceImpl.php:991（经 App\Integration\CertificateTemplateJsonRpcClient::getUserCertificate）; admission-center/app/Service/Implement/EnrollServiceImpl.php:950（经 App\Integration\CertificateTemplateJsonRpcClient::getUserCertificate） 等共13处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'certificate_id' => null, // mixed
     *         'certificate_url' => null, // mixed
     *         'certificate_status' => null, // mixed
     *         'created_at' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/CertificateGenerateService.php; resource-center/app/Service/Implement/CertificateServiceImpl.php
     */
    public function getUserCertificate(array $params):array;


    /**
     * 获取用户证书资源id
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'certificate_id' => [''], // array<string>
     * ];
     * 调用点: admission-center/app/Service/Implement/AdmissionManageServiceImpl.php:1051（经 App\Integration\CertificateTemplateJsonRpcClient::getUserCertificateResourceId）; admission-center/app/Service/Implement/ExamPlanDetailServiceImpl.php:94（经 App\Integration\CertificateTemplateJsonRpcClient::getUserCertificateResourceId）; attendance-center/app/Service/Implement/LeaveRecordServiceImpl.php:1410（经 App\Integration\CertificateGenerateRpcClient::getUserCertificateResourceId） 等共5处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'generate_status' => null, // mixed
     *         'resource_id' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（attendance-center/app/Service/Implement/LeaveRecordServiceImpl.php::getCertificate; form-center/app/Service/Implement/FillingFormServiceImpl.php::getCertificate）；服务端实现: resource-center/app/JsonRpc/CertificateGenerateService.php; resource-center/app/Service/Implement/CertificateServiceImpl.php
     */
    public function getUserCertificateResourceId(array $params):array;

    /**
     * 获取用户证书生成信息
     * @param array $params
     * @return array
     */
    public function getCertificateGenerates(array $params):array;

    /**
     * 获取用户证书编号
     * @param array $params
     * @return array
     */
    public function getUserCertificateCode(array $params):array;
}