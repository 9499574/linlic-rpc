<?php

namespace linlic\JsonRpc;

interface AttendanceRecordServiceInterface
{
    /*
     * 考勤记录功能字段
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /**
     * 考勤记录菜单设置的接口
     * @param array $params
     * @return array
     * @Author: chengshuang
     */
    public function getConfigs(array $params): array;

    /**
     * 修改考勤记录的备注
     * @param string $attendance_record_id
     * @param string $remark
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'attendance_record_id' => '', // string
     *     'remark' => '', // string
     * ]
     * 调用点: module-center/app/Service/Implement/AttendanceQueryServiceImpl.php:280（经 App\Integration\SchedulingJsonRpcClient::editAttendanceRecordRemark）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = true; // bool
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/AttendanceRecordService.php; attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php
     */
    public function editAttendanceRecordRemark(string $attendance_record_id, string $remark): bool;

    /**
     * 获取考勤记录列表
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'select' => ['attendance_record_id', 'uid', 'date', 'remark'], // array<string>
     *     'uids' => null, // mixed
     *     'date' => [
     *         null, // mixed
     *         '', // string
     *     ], // array<string>（含 mixed 元素）
     *     'attendance_record_id' => 'string', // string
     * ];
     * 调用点: module-center/app/Service/Implement/AttendanceQueryServiceImpl.php:131（经 App\Integration\SchedulingJsonRpcClient::getAttendanceRecordList）; module-center/app/Service/Implement/AttendanceQueryServiceImpl.php:265（经 App\Integration\SchedulingJsonRpcClient::getAttendanceRecordList）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'date' => null, // mixed
     *         'uid' => null, // mixed
     *         'remark' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（module-center/app/Service/Implement/AttendanceQueryServiceImpl.php::getAttendanceQueryList; module-center/app/Service/Implement/AttendanceQueryServiceImpl.php::editRemarkForm）；服务端实现: attendance-center/app/JsonRpc/AttendanceRecordService.php; attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php
     */
    public function getAttendanceRecordList(array $params): array;
    /**
     * 获取考勤到卡提醒信息
     * @param array $params
     * @return array
     */
    public function getAttendanceClockTimes(array $params): array;

}