<?php

namespace linlic\JsonRpc;

interface SpaceUseServiceInterface
{

    /**
     * 空间使用明细-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function spaceUseField($params):array;

    /**
     * 空间使用明细-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function spaceUseConf($params):array;

    /**
     * 获取设置配置
     * @param array $params
     * @return array
     */
    public function getSetConf(array $params):array;

    /**
     * 记录空间使用明细
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'room_id' => null, // mixed
     *     'business_id' => null, // mixed
     *     'type' => 3, // int
     *     'begin_time' => '', // string
     *     'end_time' => '', // string
     *     'purpose' => '验证房间是否被占用', // string
     *     'uid' => null, // mixed
     *     'org_id' => null, // mixed
     *     'searchable' => 1, // int
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9055（经 App\Integration\SpaceUseJsonRpcClient::recordSpaceUse）; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9087（经 App\Integration\SpaceUseJsonRpcClient::recordSpaceUse）; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9122（经 App\Integration\SpaceUseJsonRpcClient::recordSpaceUse）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => 'success', // string
     *     'space_use_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SpaceUseService.php; skill-center/app/Service/Implement/SpaceUseServiceImpl.php
     */
    public function recordSpaceUse(array $params):array;

    /**
     * 查询可用房间
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => '', // string
     *     'menu_id' => [''], // array<string>
     *     'system_id' => '', // string
     *     'begin_time' => '', // string
     *     'end_time' => '', // string
     *     'people_number' => '', // string
     * ];
     * 调用点: dw-center/app/Service/DataScreen/TrainingDashboardService.php:72（经 App\Integration\SpaceUseJsonRpc::getAllRooms）; dw-center/app/Service/DataScreen/SkillCenterDashboardService.php:81（经 App\Integration\SpaceUseJsonRpc::getAllRooms）; teaching-activity-center/app/Service/Components/BaseInfoComponent.php:347（经 App\Integration\SpaceUseJsonRpcClient::selectAvailableRoom） 等共4处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'value' => null, // mixed
     *         'label' => null, // mixed
     *         'room_id' => null, // mixed
     *         'room_name' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SpaceUseService.php; skill-center/app/Service/Implement/SpaceUseServiceImpl.php；调用方读取字段: dw-center/app/Integration/SpaceUseJsonRpc.php::getAllRooms
     */
    public function selectAvailableRoom(array $params):array;

    /**
     * 删除空间使用明细
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'space_use_id' => 'string', // string
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:9208（经 App\Integration\SpaceUseJsonRpcClient::deleteSpaceUse）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => null, // mixed
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SpaceUseService.php; skill-center/app/Service/Implement/SpaceUseServiceImpl.php
     */
    public function deleteSpaceUse(array $params):array;

    /**
     * 获取房间使用时间列表
     * @param array $params
     * @return array
     */
    public function getSpaceUseTimeList(array $params):array;
}
