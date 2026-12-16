<?php

namespace linlic\JsonRpc;
/**
 * 获取用户科室编号
 */
interface UserHdIdsServiceInterface
{
    /**
     * 查询用户绑定的科室或者轮转的科室编号
     * 优先查询用户的科室 当没有查询到时候则查询轮转科室
     * @param array $uid
     * @param string $menu_id 如果有菜单id，则查询依赖菜单的轮转计划科室编号
     * @param string $start_date 2024-06-20
     * @param string $end_date 2024-06-20
     * @return array [123=>[],456=>[111222,33333]]
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'uid' => [
     *         null, // mixed
     *     ], // array<string>（含 mixed 元素）
     *     'menu_id' => '', // string
     *     'start_date' => '', // string
     *     'end_date' => '', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/EnrollServiceImpl.php:703（经 App\Integration\UserHdIdsRpcClient::getUserBindCyclePlanHdIds）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:834（经 App\Integration\UserHdIdsRpcClient::getUserBindCyclePlanHdIds）; attendance-center/app/Service/Implement/AttendanceAppServiceImpl.php:1292（经 App\Integration\UserHdIdsRpcClient::getUserBindCyclePlanHdIds） 等共40处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '<dynamic_key>' => null, // mixed（动态键）
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserHdIdsService.php；调用方读取字段: cycle-center/app/Service/Implement/SelfSelectDptServiceImpl.php::add; skill-center/app/Service/Implement/EquipmentLendBaseService.php::handleSubmitFlow
     */
    public function getUserBindCyclePlanHdIds(array $uid,string $menu_id ,string $start_date,string $end_date): array;
}