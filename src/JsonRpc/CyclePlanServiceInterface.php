<?php

namespace linlic\JsonRpc;

interface CyclePlanServiceInterface
{
    /**
     * 数据共享
     * @param $params
     * @return array
     */
    public function dataSharing($params):array;
    /**
     * 新建排班-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function planField($params):array;

    /**
     * 新建排班-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function planConf($params):array;

    /**
     * 排班记录-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function planLogField($params):array;

    /**
     * 获取轮转排班已存在的用户ID
     * @param array $params ['system_id'=>'111','start_date'=>'2024-3-20']
     * @return array
     */
    public function getCyclePlanExistsUserId(array $params):array;

    /**
     * 获取轮转排班计划名称下拉框
     * @param int $org_id
     * @param string $system_id
     * @param string $menu_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => '', // string
     *     'menu_id' => '', // string
     * ]
     * 调用点: field-conf-center/app/Service/Implement/CyclePlanConfServiceImpl.php:40（经 App\Integration\CyclePlanRpcClient::getPlanNameOptions）; field-conf-center/app/Service/Implement/CyclePlanConfServiceImpl.php:92（经 App\Integration\CyclePlanRpcClient::getPlanNameOptions）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'label' => null, // mixed
     *         'value' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanService.php; cycle-center/app/Service/Implement/CyclePlanRecordServiceImpl.php; cycle-center/app/Service/Implement/CyclePlanServiceImpl.php
     */
    public function getPlanNameOptions(int $org_id,string$system_id,string $menu_id):array;

    /**
     * 获取轮转排班用户列表
     * @param int $org_id
     * @param string $system_id
     * @param string $menu_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => '', // string
     *     'menu_id' => '', // string
     * ]
     * 调用点: field-conf-center/app/Service/Implement/CyclePlanConfServiceImpl.php:50（经 App\Integration\CyclePlanRpcClient::getUserList）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'label' => null, // mixed
     *         'value' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanService.php; cycle-center/app/Service/Implement/CyclePlanRecordServiceImpl.php; cycle-center/app/Service/Implement/CyclePlanServiceImpl.php
     */
    public function getUserList(int $org_id, string $system_id, string $menu_id):array;

    /**
     * 获取我的轮转计划列表字段
     * @param array $params
     * @return array
     */
    public function getMyCyclePlanFields(array $params):array;

    /**
     * 获取轮转模板筛选条件
     * @param array $params
     * @return array
     */
    public function getCycleTemplateFilter(array $params):array;

    /**
     * 获取轮转子模板筛选条件
     * @param array $params
     * @return array
     */
    public function getCycleSubTemplateFilter(array $params):array;


    /**
     * 导入前置表单配置
     * @param array $params
     * @return array
     */
    public function importPreFormConfig(array $params): array;

    /**
     * 导入模板配置
     * @param array $params
     * @return array
     */
    public function importTemplateConfig(array $params): array;

    /**
     * 导入模板校验
     * @param array $params
     * @return array
     */
    public function importValidConfig(array $params): array;

    /**
     * 导入模板数据
     * @param array $params
     * @return array
     */
    public function importData(array $params): array;

    /**
     * 销假排班
     * @param array $params
     * * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'uid' => 'string', // string
     *     'menu_id' => 'string', // string
     *     'data' => [
     *         'start_at' => '2026-01-01 00:00:00', // string
     *         'end_at' => '2026-01-01 00:00:00', // string
     *     ],
     * ];
     * 调用点: attendance-center/app/JsonRpc/LeaveService.php:952（经 App\Integration\CycleViewJsonRpcClient::revokeLeavePassNotice）; attendance-center/app/JsonRpc/LeaveService.php:991（经 App\Integration\CycleViewJsonRpcClient::revokeLeavePassNotice）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [200]; // array<int>
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanService.php; cycle-center/app/Service/Implement/CyclePlanUserDetailServiceImpl.php
     * * */
    public function userMakeUp(array $params): array;

    /**
     * 获取轮转退出设置
     * */
    public function getCyclePlanDelSet(array $params,array $menu_id): array;

}