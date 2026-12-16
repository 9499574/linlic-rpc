<?php

namespace linlic\JsonRpc;

/**
 * 提交流程服务
 */
interface SubmitFlowServiceInterface
{
    /**
     * 新流程提交
     * @param int $org_id 机构编号
     * @param string $system_id 系统编号
     * @param string $menu_id 菜单编号
     * @param string $business_id 业务ID
     * @param string $uid 提交人编号
     * @param array $hd_id 提交人科室 ["1","2"]
     * @param array $business_params 业务参数 ['ask_type'=>1,'ask_number'=>3]
     * @return array
     */
    public function newSubmit(
        int $org_id,
        string $system_id,
        string $menu_id,
        string $business_id,
        string $uid,
        array $hd_id,
        array $business_params = []
    ): array;

    /**
     * 重新提交流程
     * @param int $org_id 机构编号
     * @param string $system_id 系统编号
     * @param string $menu_id 菜单编号
     * @param string $flow_id 流程编号
     * @param string $business_id 业务ID
     * @param string $uid 提交人编号
     * @param array $hd_id 提交人科室 ["1","2"]
     * @param array $business_params 业务参数 ['ask_type'=>1,'ask_number'=>3]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => '', // string
     *     'menu_id' => '', // string
     *     'flow_id' => '', // string
     *     'business_id' => '', // string
     *     'uid' => '', // string
     *     'hd_id' => [
     *         null, // mixed
     *     ], // array<string>（含 mixed 元素）
     *     'business_params' => [
     *         'detail_params' => [
     *             'system_id' => 'string', // string
     *             'menu_id' => 'string', // string
     *             'enroll_id' => 'string', // string
     *             'uid' => 'string', // string
     *             'plan_type' => 'string', // string
     *             'admission_plan_id' => 'string', // string
     *             'attendance_rs_id' => '', // string
     *             'attendance_record_id' => 'string', // string
     *             'form_id' => null, // mixed
     *             'revoke_record_id' => null, // mixed
     *             'leave_record_id' => null, // mixed
     *             'user_gen_id' => null, // mixed
     *             'grad_task_uid' => null, // mixed
     *             'self_select_dpt_id' => null, // mixed
     *             'exam_id' => 'string', // string
     *             'filling_form_template_id' => '', // string
     *             'filling_form_id' => 'string', // string
     *             'module_configs' => 'string', // string
     *             'report_type' => 'string', // string
     *             'finish_id' => 'string', // string
     *             'project_id' => 'string', // string
     *             'declare_method_type' => 'string', // string
     *             'biz_id' => 'string', // string
     *             'hd_id' => 'string', // string
     *             'center_id' => 'string', // string
     *             'item_id' => 'string', // string
     *             'user_assessment_id' => 'string', // string
     *             'assess_id' => 'string', // string
     *             'edit_id' => null, // mixed
     *             'paper_id_arr' => [], // array
     *             'paper_id' => 'string', // string
     *             'type' => 1, // int
     *             'lend_record_id' => null, // mixed
     *             'select_type' => 2, // int
     *             'sup_fdbk_score_id' => 'string', // string
     *             'activity_id' => '', // string
     *             'examine_type' => 'leave', // string
     *             'apply_id' => null, // mixed
     *             'apply_type' => '', // string
     *             'scene' => 2, // int
     *             'annex_type_id' => null, // mixed
     *             'td_id' => 'string', // string
     *         ],
     *         'data_params' => [
     *             'training_base_code' => '', // string
     *             'plan_type' => 'string', // string
     *             'admission_hospital_id' => 'string', // string
     *             'leave_type' => null, // mixed
     *             'leave_length' => null, // mixed
     *             'sd_id' => null, // mixed
     *             'hd_id' => null, // mixed
     *             '<dynamic_key>' => '', // string（动态键）
     *             'user->sd_id' => null, // mixed
     *             'user->hd_id' => null, // mixed
     *             'user->staff_room_id' => null, // mixed
     *             'user->standard_base_id' => null, // mixed
     *             'total_score' => 0.0, // float
     *             'target_user' => '', // string
     *             '<field>' => '', // string（动态键）
     *             'item_source' => 'string', // string
     *             'activity_level_id' => null, // mixed
     *             'course_name' => null, // mixed
     *             'paper_name' => 'string', // string
     *             'type_id' => '', // string
     *             'room_use' => '', // string
     *             'room_ids' => [], // array
     *             'room_floor' => [], // array
     *             'lend_length' => null, // mixed
     *             'equipment_name_str' => '', // string
     *             'cycle' => null, // mixed
     *             'type' => '', // string
     *             'level' => '', // string
     *             'name' => '', // string
     *             'apply_type' => '', // string
     *             'user_type_1' => '', // string
     *             'qualification_id' => 'string', // string
     *         ],
     *         'module_group' => 'attendance_restore_sign', // string
     *         'user_params' => [
     *             'clinical_teacher' => [], // array
     *             'teacher_id' => 0, // int
     *             'uid' => null, // mixed
     *             'target_uid' => null, // mixed
     *             '<k>' => null, // mixed（动态键）
     *             'attendance_target' => null, // mixed
     *             'supervision_user' => null, // mixed
     *             '<field>' => [], // array（动态键）
     *             'exchange_uid' => [], // array
     *             'department_head' => null, // mixed
     *             'commander' => null, // mixed
     *             'secretary' => null, // mixed
     *         ],
     *         'adjust_mode' => 2, // int
     *         'userinfo_params' => [
     *             'standard_base_id' => [], // array
     *         ],
     *     ],
     * ]
     * 调用点: admission-center/app/Service/Implement/EnrollServiceImpl.php:720（经 App\Integration\SubmitFlowJsonRpcClient::reSubmit）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:874（经 App\Integration\SubmitFlowJsonRpcClient::reSubmit）; attendance-center/app/Service/Implement/AttendanceAppServiceImpl.php:1333（经 App\Integration\SubmitFlowJsonRpcClient::reSubmit） 等共45处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => '提交失败', // string
     *     'data' => [
     *         'reason' => null, // mixed
     *         'flow_id' => null, // mixed
     *         'status' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: flow-center/app/JsonRpc/SubmitFlowService.php; flow-center/app/Service/Implement/SubmitFlowServiceImpl.php; flow-center/app/Service/Implement/FlowServiceImpl.php
     */
    public function reSubmit(
        int $org_id,
        string $system_id,
        string $menu_id,
        string $flow_id,
        string $business_id,
        string $uid,
        array $hd_id,
        array $business_params = []
    ):array;

    /**
     * 销毁提交的流程
     * @param int $org_id
     * @param string $system_id
     * @param string $menu_id
     * @param string $flow_id
     * @param string $uid
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => '', // string
     *     'menu_id' => '', // string
     *     'flow_id' => '', // string
     *     'uid' => '', // string
     * ]
     * 调用点: attendance-center/app/Service/Implement/AttendanceAppServiceImpl.php:1570（经 App\Integration\SubmitFlowJsonRpcClient::destroySubmit）; attendance-center/app/Service/Implement/LeaveBaseService.php:269（经 App\Integration\SubmitFlowJsonRpcClient::destroySubmit）; form-center/app/Service/Implement/UserComprehensiveAssessmentServiceImpl.php:1052（经 App\Integration\SubmitFlowJsonRpcClient::destroySubmit） 等共14处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => '提交失败', // string
     *     'data' => [
     *         'reason' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: flow-center/app/JsonRpc/SubmitFlowService.php; flow-center/app/Service/Implement/SubmitFlowServiceImpl.php
     */
    public function destroySubmit(
        int $org_id,
        string $system_id,
        string $menu_id,
        string $flow_id,
        string $uid
    ):array;

    /**
     * 获取审核表单
     * @param string $flow_id
     * @return array
     */
    public function getAuditingForms(string $flow_id): array;
    /**
     * 获取审核主表信息
     * @param string $flow_id
     * @return array
     */
    public function getFlowInfo(string $flow_id): array;

    /**
     * 批量删除流程
     * @param int $orgId
     * @param array $flowIds
     * @return bool
     */
    public function deleteFlow(int $orgId,array $flowIds):bool;
}