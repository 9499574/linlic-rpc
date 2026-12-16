<?php

namespace linlic\JsonRpc;

interface AdmissionExamServiceInterface
{
    /**
     * 功能字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function admissionExamField(array $params):array;

    /**
     * 功能配置
     * @param array $params
     * @return array
     */
    public function admissionExamConf(array $params):array;

    /**
     * 获取筛选下拉选项
     * @param array $params
     * @param string $key
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'params' => [
     *         'org_id' => '', // string
     *         'admission_year' => 'string', // string
     *         'batch_dict' => 'string', // string
     *         'admission_type_id' => 'string', // string
     *         'search_params' => [
     *             '<key>' => null, // mixed（动态键）
     *         ],
     *         'where' => null, // mixed
     *         'userIds' => null, // mixed
     *         'role_attr_id' => null, // mixed
     *     ],
     *     'key' => 'admissionExamPlanUserFilter', // string
     * ]
     * 调用点: user-center/app/Service/Implement/SelectUserCustomFilterImpl.php:145; user-center/app/Service/Implement/SelectUserCustomDataImpl.php:97; field-conf-center/app/Service/Implement/AdmissionExamConfServiceImpl.php:34（经 App\Integration\AdmissionExamRpcClient::getFilterOptions） 等共6处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'label' => '科室', // string
     *         'options' => [], // array
     *         'uid' => null, // mixed
     *         'base_id' => null, // mixed
     *         'hd_id' => null, // mixed
     *         'admission_plan_name' => null, // mixed
     *         'admission_type_id' => null, // mixed
     *         'admission_hospital_id' => null, // mixed
     *         'admission_year' => null, // mixed
     *         'bach_dict' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: admission-center/app/JsonRpc/AdmissionExamService.php; admission-center/app/Service/Implement/AdmissionInfoServiceImpl.php; admission-center/app/Service/Implement/ExamPlanServiceImpl.php
     */
    public function getFilterOptions(array $params, string $key):array;

    /**
     * 获取机构设置
     * @param array $params
     * @return array
     */
    public function admissionExamOrgSet(array $params):array;


}