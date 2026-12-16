<?php

namespace linlic\JsonRpc;

interface OrgServiceInterface
{
    /**
     * 获取机构信息
     *
     * @param int $orgId 机构ID
     * @return array
     * // 返回示例
     * //   [
     * //     "id": 48,
     * //     "org_id": 610427129594953728,
     * //     "org_name": "成都市第七人民医院",
     * //     "customer_id": 19009,
     * //     "org_logo": "610427135601168384",
     * //     "org_status": 1,
     * //     "account_type": 1,
     * //     "org_account": "cddqrmyy",
     * //     "org_domain": "cddqrmyy.ccmtv.cn",
     * //     "account_num": 0,
     * //     "storage_capacity": 0,
     * //     "sms_num": 0,
     * //     "created_at": "2024-01-29 10:59:28",
     * //     "updated_at": "2024-01-29 10:59:30",
     * //     "deleted_at": null,
     * //     "created_by": 608729674080534529,
     * //     "updated_by": 608729674080534529,
     * //     "deleted_by": 0
     * //   ]
     * @user zhaodongsheng
     * @time 2024/1/29 10:57
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $orgId = ''; // string
     * 调用点: admission-center/app/Service/Implement/AdmissionManageServiceImpl.php:955（经 App\Integration\OrgJsonRpcClient::getInfoByOrgId）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:185（经 App\Integration\OrgJsonRpcClient::getInfoByOrgId）; admission-center/app/Service/Implement/EnrollMenuConf.php:43（经 App\Integration\OrgJsonRpcClient::getOrgSimpleInfo） 等共54处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'customer_name' => null, // mixed
     *     'created_by' => null, // mixed
     *     'org_logo' => [
     *         [
     *             'name' => null, // mixed
     *             'url' => null, // mixed
     *             'resource_id' => null, // mixed
     *         ],
     *     ],
     *     'org_name' => null, // mixed
     * ];
     * 响应依据: 服务端实现: org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php; org-center/app/Service/Implement/CrmServiceImpl.php；调用方读取字段: user-center/app/Service/Implement/UserServiceImpl.php::detail; user-center/app/Service/Implement/UserServiceImpl.php::loginUserInfo
     */
    public function getInfoByOrgId(string $orgId): array;

    /**
     * 获取机构信息(表里面的一条记录)
     * @param int $orgId
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $orgId = 0; // int
     * 调用点: admission-center/app/Service/Implement/ExamPlanServiceImpl.php:128（经 App\Integration\OrgRpcClient::getOrgSimpleInfo）; admission-center/app/Service/Implement/AdmissionExamServiceImpl.php:1084（经 App\Integration\OrgRpcClient::getOrgSimpleInfo）; attendance-center/app/Service/Implement/OnSiteSignServiceImpl.php:710（经 App\Integration\OrgJsonRpcClient::getOrgSimpleInfo） 等共62处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'org_domain' => null, // mixed
     *     'org_manage_uid' => null, // mixed
     * ];
     * 响应依据: 调用方读取字段（message-center/app/Service/Implement/NoticeServiceImpl.php::getNoticePreviewUrl; message-center/app/Service/Implement/TodoServiceImpl.php::getRegisterData; supervision-center/app/Service/Implement/SupervisionFeedbackServiceImpl.php::list 等共5处）；服务端实现: org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php
     */
    public function getOrgSimpleInfo(int $orgId):array;

    /**
     * 根据状态获取机构列表
     *
     * @param int $status 状态 1:正常,0:停用
     * @return array
     * @user zhaodongsheng
     * @time 2024/6/17 下午3:22
     */
    public function getOrgsByStatus(int $status): array;

    /**
     * 获取机构RSA公钥
     * @param int $orgId
     * @return array
     */
    public function getOrgRsaKey(int $orgId):array;

    /**
     * 域名前缀
     * @param int $orgId
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $orgId = 0; // int
     * 调用点: user-center/app/JsonRpc/UserService.php:657（经 App\Integration\OrgRpcClient::getOrgDomainPrefix）; user-center/app/Aspect/UserNameFilterPrefixAspect.php:29（经 App\Integration\OrgRpcClient::getOrgDomainPrefix）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php）
     */
    public function getOrgDomainPrefix(int $orgId):string;

    /**
     * 根据域名前缀获取机构编号
     * @param string $domainPrefix
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $domainPrefix = ''; // string
     * 调用点: user-center/app/Service/Implement/WxAppServiceImpl.php:79（经 App\Integration\OrgRpcClient::getDomainPrefixByOrgId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 服务端实现: org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php
     */
    public function getDomainPrefixByOrgId(string $domainPrefix):string;

    /**
     * 根据域名获取机构编号
     * @param string $org_domain
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $org_domain = ''; // string
     * 调用点: user-center/app/Service/Implement/AutoLoginServiceImpl.php:192（经 App\Integration\OrgRpcClient::getDomainByOrgId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 服务端实现: org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php
     */
    public function getDomainByOrgId(string $org_domain):string;

    /**
     * 批量获取机构信息
     * @param array $orgId
     * @param array $select
     * @return mixed
     */
    public function getOrgesInfo(array $orgId,array $select=['*']):array;

    /**
     * 根据机构编号获取机构ID
     * @param string $hospitalId
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $hospitalId = ''; // string
     * 调用点: user-center/app/Service/Implement/AutoLoginServiceImpl.php:197（经 App\Integration\OrgRpcClient::getHospitalIdByOrgId）; user-center/app/Service/Implement/WxAppServiceImpl.php:94（经 App\Integration\OrgRpcClient::getHospitalIdByOrgId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（org-center/app/JsonRpc/OrgService.php; org-center/app/Service/Implement/OrganizationServiceImpl.php）
     */
    public function getHospitalIdByOrgId(string $hospitalId):string;
}