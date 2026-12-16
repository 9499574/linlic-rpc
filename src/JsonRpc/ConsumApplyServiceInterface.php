<?php

namespace linlic\JsonRpc;
// 耗材申领
interface ConsumApplyServiceInterface
{
    /**
     * 功能字段
     * @param $params
     * @return array
     */
    public function getFields($params):array;

    /**
     * 功能配置
     * @param $params
     * @return array
     */
    public function getConfigs($params):array;

    /**
     * 获取耗材存放地点下拉选项
     * @param $params
     * @return array
     */
    public function getRoomOptions($params):array;

    /**
     * 流程参数
     * @param array $params
     * @return array
     */
    public function flowParams(array $params): array;

    /**
     * 流程回调
     * @param array $params
     * @return bool
     */
    public function flowCallBack(array $params): bool;

    /**
     * 耗材使用保存
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'apply_type' => 3, // int
     *     'apply_business_id' => null, // mixed
     *     'use_to' => null, // mixed
     *     'use_place' => null, // mixed
     *     'apply_time' => '', // string
     *     'flow_status' => 1, // int
     *     'consum_list' => [
     *         [
     *             'consum_store_id' => 'string', // string
     *             'use_num' => 'string', // string
     *         ],
     *     ],
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9148（经 App\Integration\ConsumApplyJsonRpcClient::consumUseSave）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'status' => 0, // int
     *     'msg' => '操作成功', // string
     *     'consum_apply_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/ConsumApplyService.php; skill-center/app/Service/Implement/ConsumApplyServiceImpl.php; skill-center/app/Service/Implement/ConsumServiceImpl.php
     */
    public function consumUseSave(array $params):array;

    /**
     * 更新耗材使用状态
     * @param array $params
     * @return array
     */
    public function consumUseStatusUpdate(array $params):array;

    /**
     * 耗材使用删除
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'consum_apply_id' => 'string', // string
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9220（经 App\Integration\ConsumApplyJsonRpcClient::consumUseDel）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'status' => 0, // int
     *     'msg' => '操作成功', // string
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/ConsumApplyService.php; skill-center/app/Service/Implement/ConsumApplyServiceImpl.php; skill-center/app/Service/Implement/ConsumServiceImpl.php
     */
    public function consumUseDel(array $params):array;

}