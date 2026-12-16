<?php

namespace linlic\JsonRpc;

interface CyclePlanUserDetailServiceInterface
{
    /**
     * 根据本院科室ID集合获取当前用户ID集合
     * @param int $org_id
     * @param array $hd_ids
     * @param array $uid
     * @param array $system_id
     * @param array $menu_id
     * @param string $operation
     * @return array
     */
    public function hdIdGetNowUserId(int $org_id,array $hd_ids,array $uid=[],array $system_id=[],array $menu_id=[],string $operation='in'):array;

    /**
     * 根据本院科室ID集合获取日期范围用户ID集合
     * @param int $org_id
     * @param array $hd_ids
     * @param string $start_date
     * @param string $end_date
     * @param array $uid
     * @param string $operation
     * @return array
     */
    public function hdIdGetDateRangeUserId(int $org_id,array $hd_ids,string $start_date,string $end_date,array $uid=[],string $operation='in'):array;

    /**
     * 考试自动发布根据参数获取用户ID集合
     * @param array $params
     * [
     * 'org_id'=>'645942843777413120',
     * 'system_id'=>'645993719636373504',
     * 'type'=>1,
     * 'date'=>'2024-05-01',
     * 'hd_id'=>["646006905047547904"],
     * 'sd_id'=>[],
     * 'stage'=>[1,2,3,99],
     * 'standard_base_id'=>[]
     * ]
     * @return array
     */
    public function examAutoPublishGetUserId(array $params):array;

    /**
     * 根据日期范围获取用户本院科室ID集合
     * @param int $org_id
     * @param array $uid
     * @param array $menu_id
     * @param string $start_date
     * @param string $end_date
     * @return array
     */
    public function dateRangeGetUserHdIds(int $org_id,array $uid,array $menu_id,string $start_date,string $end_date):array;


    /**
     * 根据机构ID、用户ID、菜单ID集合和日期获取轮转计划用户本院科室Id
     * @param string $orgId
     * @param string $uid
     * @param array $menuIds
     * @param string $date
     * @return string
     */
    public function getCycleUserDateHdId(string $orgId,string $uid,array $menuIds,string $date):string;

    /**
     * 删除轮转计划
     * @param array $params
     * * @return bool
     * * */
    public function delUserPlan(array $params):bool;

    /**
     * 退培用户置灰轮转计划
     * @param array $params
     * * * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'uid' => '', // string
     *     'system_id' => '', // string
     *     'org_id' => '', // string
     *     'start_date' => '', // string
     * ];
     * 调用点: user-center/app/Service/Implement/UserServiceImpl.php:946（经 App\Integration\CyclePlanUserDetailJsonRpcClient::revokeUserPlan）; user-center/app/Service/Implement/UserServiceImpl.php:987（经 App\Integration\CyclePlanUserDetailJsonRpcClient::revokeUserPlan）; user-center/app/Service/Custom/Scsrm.php:125（经 App\Integration\CyclePlanUserDetailJsonRpcClient::revokeUserPlan）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanUserDetailService.php; cycle-center/app/Service/Implement/CyclePlanUserDetailRpcServiceImpl.php
    * */
    public function revokeUserPlan(array $params):bool;

    /**
     * 查询学员轮转排版详情
     * @param array $field 查询字段
     * @param int $org_id 机构ID
     * @param array $system_id 系统ID
     * @param array $menu_id 菜单ID
     * @param array $hd_id 科室ID
     * @param array $uid 用户ID
     * @param array $date_range 日期范围
     * @return array
     */
    public function getUserPlanDetails(array $field, int $org_id, array $system_id = [], array $menu_id = [], array $hd_id = [], array $uid = [], array $date_range = []): array;

    /**
     * 查询学员轮转时长
     * @param int $org_id 机构ID
     * @param array $system_id 系统ID
     * @param array $menu_id 菜单ID
     * @param array $hd_id 科室ID
     * @param array $uid 用户ID
     * @param array $date_range 日期范围
     * @return array
     */
    public function getUserPlanDuration(int $org_id, array $system_id = [], array $menu_id = [], array $hd_id = [], array $uid = [], array $date_range = []): array;

    /**
     * 统计指定月份每一天的学员轮转人数
     * @param array $params
     * [
     * 'org_id' => '692476229400604673',
     * 'system_id' => '692476312259080192',
     * 'menu_id' => ['menu-872772441461866497-692771897403023360'],
     * 'uids' => ['646006905047547904','646006905047547906'],
     * 'month' => '2026-08'
     * ]
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'month' => 'string', // string
     *     'org_id' => '', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => [0], // array<int>
     *     'uids' => null, // mixed
     * ];
     * 调用点: attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php:1537（经 App\Integration\CycleViewJsonRpcClient::getEveryDayCyclePlanUserNumByMonth）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'day' => null, // mixed
     *         'user_count' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanUserDetailService.php; cycle-center/app/Service/Implement/CyclePlanUserDetailRpcServiceImpl.php
     */
    public function getEveryDayCyclePlanUserNumByMonth(array $params): array;

    /**
     * 获取某一天无需打卡的人员列表
     * @param string $day Y-m-d
     * @param array $params ['org_id'='', 'system_id'='', 'menu_ids'=[], 'uids'=[],'page'=1,'limit'=10]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'day' => '', // string
     *     'params' => [
     *         'org_id' => '', // string
     *         'system_id' => 'string', // string
     *         'menu_ids' => [0], // array<int>
     *         'uids' => [], // array
     *         'filter_uids' => null, // mixed
     *         'page' => 1, // int
     *         'limit' => 10, // int
     *     ],
     * ]
     * 调用点: attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php:2024（经 App\Integration\CycleViewJsonRpcClient::getNotClockUser）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'list' => null, // mixed
     * ];
     * 响应依据: 调用方读取字段（attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php::calendarViewNoClockStatisticsDetail）；服务端实现: cycle-center/app/JsonRpc/CyclePlanUserDetailService.php; cycle-center/app/Service/Implement/CyclePlanUserDetailRpcServiceImpl.php
     */
    public function getNotClockUser(string $day, array $params): array;
}