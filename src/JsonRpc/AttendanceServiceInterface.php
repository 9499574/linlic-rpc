<?php

namespace linlic\JsonRpc;

interface AttendanceServiceInterface
{
    /*
    * 考勤管理-根据方法名和参数，调用rpc接口
    * @param string $funcName
    * @param array $params
    * @return array
    */
    public function getFuncName(string $funcName,array $params):array;

    /*
     * 考勤管理-考勤列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /*
     * 考勤管理-考勤列表-菜单设置的接口
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     * ];
     * 调用点: field-conf-center/app/Service/Implement/AttendanceConfServiceImpl.php:25（经 App\Integration\AttendanceRpcClient::getConf）; field-conf-center/app/Service/Implement/AttendanceConfServiceImpl.php:188（经 App\Integration\AttendanceRpcClient::getConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'set_attendance' => [], // array
     *     'set_leave_normal' => [], // array
     *     'set_atdc_sign' => [], // array
     *     'set_leave' => null, // mixed
     *     'app_sign_log' => null, // mixed
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/AttendanceService.php; attendance-center/app/Service/Implement/AttendanceRuleServiceImpl.php；调用方读取字段: field-conf-center/app/Service/Implement/AttendanceConfServiceImpl.php::pageConf; field-conf-center/app/Service/Implement/AttendanceConfServiceImpl.php::appPageConf
     */
    public function getConfigs(array $params):array;

    /*
    * 根据参数 获取用户一段时间内的考勤状态信息
    * $params是一个多维数组，每个子数组里面，必须包含：user_gen_id、uid、start_date、end_date字段。
    * 返回结果格式：['61515116'=>'正常','61515117'=>'异常']，其中键值，如：61515117 表示user_gen_id。
    */
    public function getUserAtdcStatus($params):array;

    /**
     * 日常考勤明细
     * @param array $params
     * @return array
     */
    public function getUserAtdcList(array $params): array;

    /*
   * 根据用户的uid数组、起始时间、结束时间、分别返回用户的考勤信息
   * $uidArr：用户的uid数组、$atdcStatusArr：考勤状态的数组。含义：1正常 2缺卡 3迟到 4早退。如果传多个，则表示或的含义，比如传2、3则表示 缺卡或迟到的次数。
   * $startDate起始的日期、$endDate：结束的日期,格式如："2024-07-01"。
   * 如果$startDate不传，则表示返回大于开始时间的数据。$endDate，则表示返回小于开始时间的数据。如果都不传，则表示返回所有的数据。
   * 返回结果格式：['61515116'=>1,'61515117'=>2]
   */
    public function getUserAtdcInfo($uidArr,$startDate = '',$endDate = '',$atdcStatusArr = [2,3,4]):array;
    //////////////////////////////////////////////////////////////////////////对外rpc接口 开始////////////////////////////////////////////////////////////

    /*
     * 考勤管理打卡-考勤列表-功能字段列表的接口
     * @param array $params
     * @return array
    */
    public function getSignFields(array $params):array;

    /*
     * 考勤管理打卡-考勤列表-菜单设置的接口
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     *     'role_attr_id' => null, // mixed
     * ];
     * 调用点: field-conf-center/app/Service/Implement/AttendanceSignConfServiceImpl.php:53（经 App\Integration\AttendanceRpcClient::getSignConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'global' => [
     *         [
     *             'model_type' => 'form', // string
     *             'title' => '功能设置', // string
     *             'field_key' => 'fun_set', // string
     *             'content' => [
     *                 [
     *                     'field' => 'restore_sign_is_open_flow', // string
     *                     'label' => '补卡是否开启审核流程', // string
     *                     'type' => 'radio', // string
     *                     'required' => true, // bool
     *                     'options' => null, // mixed
     *                     'defaultValue' => '考勤补卡', // string
     *                 ],
     *             ],
     *             'values' => [
     *                 'restore_sign_is_open_flow' => '1', // string
     *                 'restore_sign_flow_tag_name' => '考勤补卡', // string
     *             ],
     *         ],
     *     ],
     *     'app_sign_log' => [], // array
     * ];
     * 响应依据: 服务端实现: attendance-center/app/JsonRpc/AttendanceService.php; attendance-center/app/Service/Implement/AttendanceRuleServiceImpl.php; attendance-center/app/Service/Implement/MenuConfServiceImpl.php
     */
    public function getSignConfigs(array $params):array;

    /**
     * 轮转总览人员考勤统计
     * @param array $params
     * @return array
     */
    public function getAttendanceStatisticForCycle(array $params): array;

    /**
     * 轮转总览人员科室考勤明细
     * @param array $params
     * @return array
     */
    public function getAttendanceListForCycle(array $params): array;

    /**
     * 获取用户考勤签到/签退信息
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'select' => ['uid', 'rule_sign_id', 'attendance_rule_id', 'rule_shift_id', 'start_time', 'end_time'], // array<string>（共8种实际取值示例）
     *     'uids' => [], // array
     *     'date' => [
     *         null, // mixed
     *         '', // string
     *     ], // array<string>（含 mixed 元素）
     * ];
     * 调用点: module-center/app/Service/Implement/AttendanceQueryServiceImpl.php:124（经 App\Integration\SchedulingJsonRpcClient::getUserAttendanceRuleSign）; module-center/app/Service/Implement/SchedulingDetailsServiceImpl.php:407（经 App\Integration\SchedulingJsonRpcClient::getUserAttendanceRuleSign）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'start_time' => null, // mixed
     *         'uid' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（module-center/app/Service/Implement/AttendanceQueryServiceImpl.php::getAttendanceQueryList）；服务端实现: attendance-center/app/JsonRpc/AttendanceService.php; attendance-center/app/Service/Implement/AttendanceServiceImpl.php
     */
    public function getUserAttendanceRuleSign(array $params): array;


    /**
     * 根据id获取班次名称
     * @param array $id_list
     * @return array
     * */
    public function getShiftNames(array $id_list): array;

    /**
     * 补卡流程回调
     * @param array $params
     * @return bool
     */
    public function restoreSignFlowCallBack(array $params): bool;

    /**
     * 日常考勤流程回调
     * @param array $params business_id、status
     * @return bool
     */
    public function dailyAttendanceFlowCallBack(array $params): bool;
    /**
     * 日常考勤流程参数接口
     * @param array $params
     * @return array
     */
    public function dailyAttendanceFlowParams(array $params): array;
}