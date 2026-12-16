<?php

namespace linlic\JsonRpc;

interface SystemServiceInterface
{
    /**
     * 机构添加系统
     * @param string $org_id 机构编号
     * @param array $system_id 系统编号
     * @return bool
     */
    public function orgAddSystem(string $org_id,array $system_id):bool;

    /**
     * 通过系统ID获取系统名称
     * @param string $org_id
     * @param array $system_id
     * @return array
     */
    public function systemNameList(string $org_id,array $system_id):array;

    /**
     * 通过机构ID获取系统列表
     * @param string $org_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $org_id = ''; // string
     * 调用点: admission-center/app/Service/Implement/PortalSetServiceImpl.php:98（经 App\Integration\SystemJsonRpcClient::orgSystemList）; form-center/app/JsonRpc/FormService.php:1283（经 App\Integration\SystemRpcClient::orgSystemList）; gansu-service/app/Service/Implement/SystemSummaryServiceImpl.php:76（经 App\Integration\SystemJsonRpcClient::orgSystemList） 等共33处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'system_id' => null, // mixed
     *         'system_name' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（user-center/app/Service/Implement/RoleServiceImpl.php::treeList; user-center/app/Service/Implement/TeacherDeclarationServiceImpl.php::getSystemRoleData; user-center/app/Service/Implement/UserRoleServiceImpl.php::setQuickOperation 等共4处）；服务端实现: org-center/app/JsonRpc/SystemService.php; org-center/app/Service/Implement/OrgContractServiceImpl.php
     */
    public function orgSystemList(string $org_id):array;

    /**
     * 查询机构全部系统ID
     * @param string $org_id
     * @return array
     */
    public function getOrgAllSystemId(string $org_id):array;

    /**
     * 系统正常状态列表
     * @param string $org_id
     * @return array 返回正常状态的系统列表
     */
    public function systemNormalStatusList(string $org_id):array;

    /**
     * 获取系统信息
     * @param string $org_id
     * @param string $system_id
     * @return mixed
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => '', // string
     *     'system_id' => '', // string
     * ]
     * 调用点: field-conf-center/app/Service/Implement/CommonConfServiceImpl.php:99（经 App\Integration\SystemJsonRpcClient::getSystemInfo）; flow-center/app/Traits/SystemInfoTrait.php:24（经 App\Integration\SystemJsonRpcClient::getSystemInfo）; message-center/app/Service/Implement/PushMessageLogServiceImpl.php:74（经 App\Integration\SystemJsonRpcClient::getSystemInfo） 等共27处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'system_level' => null, // mixed
     *     'system_id' => null, // mixed
     * ];
     * 响应依据: 调用方读取字段（field-conf-center/app/Service/Implement/CommonConfServiceImpl.php::systemLevel; user-center/app/Traits/UserFieldIdToNameTrait.php::getSystemLevelIsGlobal; user-center/app/JsonRpc/StaffRoomService.php::getSystemLevel 等共23处）；服务端实现: org-center/app/JsonRpc/SystemService.php
     */
    public function getSystemInfo(string $org_id,string $system_id):array;

    /**
     * 获取机构系统级别的系统列表
     * @param int $org_id
     * @param array $system_id
     * @param int $system_level
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => [0], // array<string>
     *     'system_level' => 1, // int
     * ]
     * 调用点: flow-center/app/Traits/SystemInfoTrait.php:50（经 App\Integration\SystemJsonRpcClient::getSystemLevelNormalStatusList）; form-center/app/Service/Implement/GenUserComprehensiveAssessmentServiceImpl.php:148（经 App\Integration\OrgJsonRpcClient::getSystemLevelNormalStatusList）; user-center/app/JsonRpc/UserGroupLogService.php:43（经 App\Integration\SystemRpcClient::getSystemLevelNormalStatusList） 等共17处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'system_name' => null, // mixed
     *         'system_id' => null, // mixed
     *         'system_icon' => null, // mixed
     *         'system_description' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（user-center/app/JsonRpc/UserGroupLogService.php::moduleFields; user-center/app/JsonRpc/UserGroupLogService.php::getHistoryFields; user-center/app/JsonRpc/UserService.php::getFields 等共5处）；服务端实现: org-center/app/JsonRpc/SystemService.php; org-center/app/Service/Implement/OrgContractServiceImpl.php
     */
    public function getSystemLevelNormalStatusList(int $org_id,array $system_id=[],int $system_level=1):array;

    /**
     * 字典key获取系统列表
     *
     * @param int $org_id
     * @param array $system_id
     * @param string $id_key
     * @param string $name_key
     * @return array
     * @deprecated 请使用dictKeyGetSystemOptions
     */
    public function dictKeyGetSystemData(int $org_id,array $system_id=[], string $id_key='system_id', string $name_key='system_name'): array;

    /**
     * 字典key获取系统选项
     *
     * @param int $org_id
     * @param array $system_id
     * @param string $id_key
     * @param string $name_key
     * @return array
     */
    public function dictKeyGetSystemOptions(int $orgId, int $systemId, string $menuId, array $select = [], array $where = []): array;


    /**
     * 获取系统信息列表
     * @param array $systemId
     * @param array $select
     * @return array
     */
    public function getSystemInfoList(array $systemId,array $select=["*"]):array;


    /**
     * 获取机构全局系统ID(有可能返回空)
     * @param int $orgId
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $orgId = 0; // int
     * 调用点: admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:1085（经 App\Integration\SystemJsonRpcClient::getOrgGlobalSystemId）; form-center/app/Service/Implement/FillingFormServiceImpl.php:1947（经 App\Integration\SystemRpcClient::getOrgGlobalSystemId）; mooc-center/app/Service/Components/SelectUserList.php:36（经 App\Integration\SystemRpcClient::getOrgGlobalSystemId） 等共8处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = ''; // string
     * 响应依据: 服务端实现: org-center/app/JsonRpc/SystemService.php
     */
    public function getOrgGlobalSystemId(int $orgId):string;

}