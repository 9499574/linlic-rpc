<?php

namespace linlic\JsonRpc;

interface LeaveServiceInterface
{
    /**
     * 获取机构的请假类型下拉选项
     * @param int $orgId
     * @param int $systemId
     * @param string $menuId
     * @param array $select
     * @param array $where
     * @return array
     */
    public function getLeaveTypeOptions(int $orgId, int $systemId, string $menuId, array $select = [], array $where = []): array;

    /*
    * 请假管理-根据方法名和参数，调用rpc接口
    * @param string $funcName
    * @param array $params
    * @return array
    */
    public function getFuncName(string $funcName,array $params):array;

    /*
     * 请假管理-请假列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /*
     * 请假管理-请假列表-菜单设置的接口
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     * ];
     * 调用点: field-conf-center/app/Service/Implement/AttendanceLeaveConfServiceImpl.php:34（经 App\Integration\LeaveRpcClient::getConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'set_leave' => [], // array
     *     'set_revoke_leave' => [], // array
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/LeaveService.php; attendance-center/app/Service/Implement/LeaveTypeServiceImpl.php
     */
    public function getConfigs(array $params):array;

    /**
     * 请假流程审核回调
     * @param array $params
     * @return bool
     */
    public function leaveAuditCallback(array $params): bool;

    /**
     * 销假流程审核回调
     * @param array $params
     * @return bool
     */
    public function RevokeAuditCallback(array $params): bool;

    /**
     * 请假流程参数
     * @param array $params
     * @return array
     */
    public function leaveFlowParams(array $params): array;

    /**
     * 销假流程参数
     * @param array $params
     * @return array
     */
    public function revokeFlowParams(array $params): array;

    /**
     * 请假流程自定义用户类型
     * @param array $params
     * @return array
     */
    public function LeaveFlowCustomUserType(array $params): array;

    /**
     * 销假流程自定义用户类型
     * @param array $params
     * @return array
     */
    public function RevokeFlowCustomUserType(array $params): array;

    /**
     * 获取请假统计数据
     * leave_type_ids,org_id,system_id,menu_id 非必填
     * @param array $params 'start_at' => '2024-07-10 00:00:00', 'end_at' => '2024-07-12 00:00:00', 'uids' => [], 'leave_type_ids' => [], 'org_id' => '', 'system_id' => '', 'menu_id' => '',
     * @return array
     */
    public function getLeaveStatisticData(array $params): array;
    /**
     * 获取每日请假类型记录
     * menu_ids 必填,conditions 必填 month=>uids,月份key=>uids value用户ids数组 ;
     * @param array $params  'menu_ids' => [],'conditions'=>['2026-01' => ['1','2'], '2026-02' => ['1','2']]
     * @return array [['uid1'=>[‘2026-01-01’=>'事假',‘2026-01-02’=>'年假'],'uid2'=>[‘2026-01-01’=>'病假',‘2026-01-02’=>'年假']]]
     */
    public function getLeaveRecordData(array $params): array;

    /**
     * 获取用户的请假天数，列表
     * @param array $params //org_id start_at end_at system_id uid
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => '', // string
     *     'system_id' => '', // string
     *     'start_at' => '', // string
     *     'end_at' => '', // string
     *     'uid' => 'string', // string
     * ];
     * 调用点: form-center/app/Service/Implement/Customize/ScsrmCustomServiceImpl.php:239（经 App\Integration\LeaveServiceRpcClient::getUserLeaveDays）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'uid' => null, // mixed
     *         'start_at' => null, // mixed
     *         'end_at' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（form-center/app/Service/Implement/Customize/ScsrmCustomServiceImpl.php::getStuHosSubsidyList）；服务端实现: attendance-center/app/JsonRpc/LeaveService.php; attendance-center/app/Service/Implement/LeaveRecordServiceImpl.php
     * */
    public function getUserLeaveDays(array $params): array;

    /**
     * 证书功能参数
     * @param $params
     * @return array
     */
    public function getCertDomainParams($params): array;
    /**
     * 证书模块数据详情
     * @param $params
     * @return array
     */
    public function getCertModuleDataDetail($params): array;
    /**
     * 证书获取模块列表数据
     * @param $params
     * @return array
     */
    public function getCertModuleDataList($params): array;
    /**
     * 证书模块功能规则
     * @param $params
     * @return array
     */
    public function getCertModuleRule($params): array;

    /**
     * 证书模块人员列表
     * @param $params
     * @return array
     */
    public function getCertModuleUser($params): array;
    /**
     * 请假撤回判断
     * @param $params
     * @return array
     */
    public function WithdrawJudge($params): array;


}