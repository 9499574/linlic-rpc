<?php

namespace linlic\JsonRpc;

interface TeacherEvaluationServiceInterface
{

    /**
     * 师资评估-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function teacherEvaluationField($params):array;

    /**
     * 师资评估-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => -1, // int
     * ];
     * 调用点: field-conf-center/app/Service/Implement/TeacherEvaluationRecordConfServiceImpl.php:28（经 App\Integration\TeacherEvaluationRecordRpcClient::teacherEvaluationConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'global' => [], // array
     *     'add_record' => [], // array
     *     'record_list' => [], // array
     *     'target_set' => [], // array
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/TeacherEvaluationService.php; form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php
     */
    public function teacherEvaluationConf($params):array;

    /**
     * 获取设置配置
     * @param array $params
     * @return array
     */
    public function getSetConf($params):array;

    /**
     * 师资评估-科室统计-模块字段
     * @param array $params
     * @return array
     */
    public function teacherEvaluationKsField($params):array;
}
