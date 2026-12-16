<?php

namespace linlic\JsonRpc;

interface OnSiteSignServiceInterface
{
    /*
    * 考勤管理-根据方法名和参数，调用rpc接口
    * @param string $funcName
    * @param array $params
    * @return array
    */
    public function getFuncName(string $funcName,array $params):array;
    /**
     * 现场签到列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /**
     * 现场签到列表-菜单设置的接口
     * @param array $params
     * @return array
     */
    public function getConfigs(array $params):array;

    /**
     *
     * @param string $org_id 机构id
     * @param string $system_id 系统id
     * @param string $menu_id 菜单id
     * @param string $event_name 活动名称
     * @param string $start_time 开始时间
     * @param string $end_time 结束时间
     * @param array $uid_arr 活动人员
     * @param string $qr_rf_seconds 二维码刷新时间
     * @param array $module_params 模块其他参数
     * @return array
     */
    /**
     * 活动新增二维码
     * @param array $params
     * $params中参数 string org_id 机构id system_id 系统id menu_id 菜单id event_name 活动名称 start_time 开始时间 end_time 结束时间
     * int user_limit 适用考勤对象(1不限 2指定对象) array uid_arr 考勤对象user_limit为1时非必传为2时必传
     * string qr_rf_seconds 二维码刷新时间非必填默认0 array $module_params 模块其他参数
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     *     'event_name' => 'string', // string
     *     'user_limit' => '', // string
     *     'start_time' => '2026-01-01 00:00:00', // string
     *     'end_time' => '2026-01-01 00:00:00', // string
     *     'uid_arr' => [], // array
     *     'qr_rf_seconds' => 'string', // string
     *     'module_params' => [
     *         'skill_assess_id' => 'string', // string
     *         'callback' => 'linlic\\JsonRpc\\SkillAssessServiceInterface\\signInCallBack', // string
     *         'callback_params' => 'string', // string
     *         'redirect_url' => 'string', // string
     *         'activity_id' => 'string', // string
     *         'sign_code_lead_time' => '2026-01-01 00:00:00', // string
     *         'sign_code_delay_time' => '2026-01-01 00:00:00', // string
     *         'sign_interval_time' => '2026-01-01 00:00:00', // string
     *         'checkCallBack' => 'linlic\\JsonRpc\\TeachingActivityServiceInterface\\checkSign...', // string
     *         'checkCallBack_params' => [
     *             'business_id' => 'string', // string
     *             'config_id' => 'string', // string
     *         ],
     *     ],
     *     'cate_id' => '815983608935370752', // string
     *     'attendance_rule_id' => 0, // int
     *     'area' => [], // array
     * ];
     * 调用点: skill-center/app/Service/Implement/SkillAssessServiceImpl.php:5459（经 App\Integration\OnSiteSIgnJsonRpcClient::activityAddQrcode）; skill-center/app/Service/Implement/SkillAssessFormAbstractService.php:583（经 App\Integration\OnSiteSIgnJsonRpcClient::activityAddQrcode）; skill-center/app/Service/Implement/CallingAccessServiceImpl.php:890（经 App\Integration\OnSiteSIgnJsonRpcClient::activityAddQrcode） 等共5处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'status' => 0, // int
     *     'message' => 'cate_id required of params', // string
     *     'attendance_rule_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/OnSiteSignService.php; attendance-center/app/Service/Implement/OnSiteSignServiceImpl.php
     */
    public function activityAddQrcode(array $params):array;

    /**
     * 活动编辑二维码
     * @param string $attendance_rule_id 现场签到id
     * @param string $event_name 活动名称
     * @param string $start_time 开始时间
     * @param string $end_time 结束时间
     * @param array $uid_arr 活动人员
     * @param string $qr_rf_seconds 二维码刷新时间
     * @param array $module_params 模块其他参数
     * @return array attendance_rule_id qrcode_url
     */
    /**
     * 活动编辑二维码
     * @param array $params
     * $params中参数 string $attendance_rule_id 现场签到id event_name 活动名称 start_time 开始时间 end_time 结束时间
     * int user_limit 适用考勤对象(0不限 1指定对象) array uid_arr 考勤对象user_limit为0时非必传 为1时必传
     * string qr_rf_seconds 二维码刷新时间非必填默认0 array $module_params 模块其他参数
     * $module_params 中包含 string callback 回调rpc string array callback_params 回调参数 string redirect_url 成功跳转地址
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     *     'event_name' => 'string', // string
     *     'user_limit' => '', // string
     *     'start_time' => '2026-01-01 00:00:00', // string
     *     'end_time' => '2026-01-01 00:00:00', // string
     *     'uid_arr' => [], // array
     *     'qr_rf_seconds' => 'string', // string
     *     'module_params' => [
     *         'skill_assess_id' => 'string', // string
     *         'callback' => 'linlic\\JsonRpc\\SkillAssessServiceInterface\\signInCallBack', // string
     *         'callback_params' => 'string', // string
     *         'redirect_url' => 'string', // string
     *         'activity_id' => 'string', // string
     *         'sign_code_lead_time' => '2026-01-01 00:00:00', // string
     *         'sign_code_delay_time' => '2026-01-01 00:00:00', // string
     *         'sign_interval_time' => '2026-01-01 00:00:00', // string
     *         'checkCallBack' => 'linlic\\JsonRpc\\TeachingActivityServiceInterface\\checkSign...', // string
     *         'checkCallBack_params' => [
     *             'business_id' => 'string', // string
     *             'config_id' => 'string', // string
     *         ],
     *     ],
     *     'cate_id' => '815983608935370752', // string
     *     'attendance_rule_id' => '', // string
     *     'area' => [], // array
     * ];
     * 调用点: skill-center/app/Service/Implement/SkillAssessServiceImpl.php:5457（经 App\Integration\OnSiteSIgnJsonRpcClient::activityEditQrcode）; skill-center/app/Service/Implement/SkillAssessFormAbstractService.php:581（经 App\Integration\OnSiteSIgnJsonRpcClient::activityEditQrcode）; skill-center/app/Service/Implement/CallingAccessServiceImpl.php:891（经 App\Integration\OnSiteSIgnJsonRpcClient::activityEditQrcode） 等共6处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'status' => 0, // int
     *     'message' => 'cate_id required of params', // string
     *     'attendance_rule_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/OnSiteSignService.php; attendance-center/app/Service/Implement/OnSiteSignServiceImpl.php
     */
    public function activityEditQrcode(array $params):array;

    /**
     * 活动删除二维码
     * @param string $attendance_rule_id 现场签到id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $attendance_rule_id = ''; // string
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:6891（经 App\Integration\OnSiteSIgnJsonRpcClient::activityDeleteQrcode）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'status' => 0, // int
     *     'message' => 'data_not_exist', // string
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/OnSiteSignService.php; attendance-center/app/Service/Implement/OnSiteSignServiceImpl.php; attendance-center/app/Service/Implement/AttendanceRuleServiceImpl.php
     */
    public function activityDeleteQrcode(string $attendance_rule_id):array;

    /**
     * 现场签到机构设置
     * @param array $params
     * @return array
     */
    public function getSets(array $params):array;

    /**
     * 现场签到列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getSignFields(array $params):array;

    /**
     * 现场签到列表-菜单设置的接口
     * @param array $params
     * @return array
     */
    public function getSignConfigs(array $params):array;

    /**
     * 轮转总览人员现场签到统计
     * @param array $params
     * @return array
     */
    public function getOnsiteSignStatisticForCycle(array $params): array;

    /**
     * 轮转总览人员现场签到明细
     * @param array $params
     * @return array
     */
    public function getOnsiteSignListForCycle(array $params): array;
}
