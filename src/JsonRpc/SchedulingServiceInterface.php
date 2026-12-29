<?php

namespace linlic\JsonRpc;

interface SchedulingServiceInterface
{
    /**
     * 考勤排班功能字段1
     * @param array $params
     * @return array
     */
    public function getFields(array $params) :array;

    /**
     * 考勤排班菜单配置2
     * @param array $params
     * @return array
     */
    public function menuConf(array $params):array;

    /**
     * 考勤排班机构设置3
     * @param array $params
     * @return array
     */
    public function schedulingSetConf(array $params):array;

    /**
     * 获取某一天的考勤排班数据
     * @param array $menuId
     * @param string $date
     * @return array
     */
    public function getShiftSchedulingData(array $menuId, string $date):array;

    /**
     * 获取指定月份未排班的人数统计
     * @param string $month Y-m
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'month' => '', // string
     *     'params' => [
     *         'org_id' => '', // string
     *         'system_id' => 'string', // string
     *         'menu_id' => [0], // array<int>
     *         'hd_id' => [], // array
     *         'user_ids' => null, // mixed
     *         'exclude_uids_by_day' => 'string', // string
     *     ],
     * ]
     * 调用点: attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php:1556（经 App\Integration\SchedulingRpcClient::countNoSchedulingUserNum）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'date' => null, // mixed
     *         'num' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: module-center/app/JsonRpc/SchedulingService.php; module-center/app/Service/Implement/SchedulingDetailsServiceImpl.php
     */
    public function countNoSchedulingUserNum(string $month, array $params): array;

    /**
     * 获取某一天没有排班的用户ID列表
     * @param string $day Y-m-d
     * @param array $params
     * @return array
     */
    public function getNoSchedulingUserIdsByDay(string $day, array $params): array;

    /**
     * 获取指定用户日期范围数据
     * @param string $uid
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getUserDateRangeData(string $uid,string $startDate, string $endDate): array;
}