<?php

namespace linlic\JsonRpc;

interface ScheduleServiceInterface
{

    /**
     * 模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function cheduleField($params):array;

    /**
     * 配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function cheduleConf($params):array;

    /**
     * 添加日程
     * @param $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'type' => 0, // int
     *     'schedule_title' => 'string', // string
     *     'schedule_name' => 'string', // string
     *     'start_time' => '2026-01-01 00:00:00', // string
     *     'end_time' => '2026-01-01 00:00:00', // string
     *     'uids' => null, // mixed
     *     'detail_url' => '/cfe-process/activityManage/list', // string
     *     'business_params' => [
     *         'activity_id' => 'string', // string
     *         'sid' => 'string', // string
     *         'mid' => 'string', // string
     *     ],
     *     'business_id' => 'string', // string
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:11087（经 App\Integration\ScheduleJsonRpcClient::addSchedule）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'success', // string
     * ];
     * 响应依据: 服务端实现: rule-engine/app/JsonRpc/ScheduleService.php; rule-engine/app/Service/Implement/ScheduleServiceImpl.php
     */
    public function addSchedule($params): array;

    /**
     * 修改日程
     * @param $params
     * @return array
     */
    public function updateSchedule($params): array;

    /**
     * 删除日程
     * @param $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'business_id' => 'string', // string
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:11065（经 App\Integration\ScheduleJsonRpcClient::deleteSchedule）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'success', // string
     * ];
     * 响应依据: 服务端实现: rule-engine/app/JsonRpc/ScheduleService.php; rule-engine/app/Service/Implement/ScheduleServiceImpl.php
     */
    public function deleteSchedule($params): array;
}
