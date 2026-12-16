<?php

namespace linlic\JsonRpc;

interface SdHdRelationServiceInterface
{
    /**
     * 通过标准科室ID获取对应本院科室ID
     * @param array $sdIds
     * @param int $org_id
     * @param int|null $system_id
     * @return array ['111'=>[111,2222],'2222'=>[3333,444]]
     */
    public function getSdIdByHdId(array $sdIds,int $org_id, int $system_id = null):array;

    /**
     * 通过本院科室ID获取对应标准科室ID
     * @param array $hdIds
     * @param int $org_id
     * @param int|null $system_id
     * @return array ['111'=>[111,2222],'2222'=>[3333,444]]
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'hdIds' => [
     *         null, // mixed
     *     ], // array<string>（含 mixed 元素）
     *     'org_id' => 0, // int
     *     'system_id' => 0, // int
     * ]
     * 调用点: cycle-center/app/JsonRpc/SelfselectdptService.php:233（经 App\Integration\SdHdRelationJsonRpcClient::getHdIdBySdId）; cycle-center/app/Service/Implement/CycleViewDeptServiceImpl.php:299（经 App\Integration\SdHdRelationJsonRpcClient::getHdIdBySdId）; cycle-center/app/Service/Implement/CycleViewDeptServiceImpl.php:507（经 App\Integration\SdHdRelationJsonRpcClient::getHdIdBySdId） 等共5处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '<dynamic_key>' => [], // array（动态键）
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/SdHdRelationService.php; user-center/app/Service/Implement/SdHdRelServiceImpl.php；调用方读取字段: cycle-center/app/JsonRpc/SelfselectdptService.php::changeCyclePlan; cycle-center/app/Service/Implement/CycleViewDeptServiceImpl.php::list
     */
    public function getHdIdBySdId(array $hdIds,int $org_id, int $system_id = null):array;

    /**
     * 本院科室与标准科室关联选项 返回级联数据格式
     * @param int $org_id
     * @param int|null $system_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => 0, // int
     * ]
     * 调用点: cycle-center/app/Service/Implement/CyclePlanUserDetailServiceImpl.php:99（经 App\Integration\SdHdRelationJsonRpcClient::hdSdRelationCascaderOptions）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'label' => null, // mixed
     *         'value' => null, // mixed
     *         'children' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/SdHdRelationService.php; user-center/app/Service/Implement/SdHdRelServiceImpl.php
     */
    public function hdSdRelationCascaderOptions(int $org_id, int $system_id = null):array;
}