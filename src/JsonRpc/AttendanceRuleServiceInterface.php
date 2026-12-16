<?php

namespace linlic\JsonRpc;

interface AttendanceRuleServiceInterface
{
    /**
     * 列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /**
     * 菜单设置的接口
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     * ];
     * 调用点: field-conf-center/app/Service/Implement/AttendanceRuleConfServiceImpl.php:30（经 App\Integration\AttendanceRuleRpcClient::getConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'attendance_rule_user' => [], // array
     *     'app_sign_log' => [], // array
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/AttendanceRuleService.php
     */
    public function getConfigs(array $params):array;
}