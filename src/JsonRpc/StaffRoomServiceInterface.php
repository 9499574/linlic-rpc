<?php

namespace linlic\JsonRpc;

interface StaffRoomServiceInterface
{
    public function getFields(array $params): array;

    public function getConfigs(array $params): array;

    /**
     * 获取教研室选项
     * @param string $orgId
     * @param int $systemId
     * @param string $menuId
     * @param array $select
     * @param array $where
     * @return array
     */
    public function getStaffRoomOptions(string $orgId, int $systemId, string $menuId, array $select = [], array $where = []): array;

    /**
     * 通过科室编号查询教研室
     * @param array $hdIds
     * @return array
     */
    public function getStaffRoomByHdIds(array $hdIds): array;

    /**
     * 通过教研室编号查询科室编号
     * @param array $staffRoomIds
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $staffRoomIds = ['740215286889398272']; // array<string>
     * 调用点: cycle-center/app/Service/Implement/CyclePlanServiceImpl.php:2022（经 App\Integration\StaffRoomJsonRpcClient::getHdIdByStaffRoomId）; gansu-service/app/Controller/StaffRoomIndicatorController.php:26（经 App\Integration\StaffRoomJsonRpcClient::getHdIdByStaffRoomId）; gansu-service/app/Service/Implement/StaffRoomSummaryServiceImpl.php:250（经 App\Integration\StaffRoomJsonRpcClient::getHdIdByStaffRoomId） 等共6处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '<dynamic_key>' => null, // mixed（动态键）
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/StaffRoomService.php；调用方读取字段: gansu-service/app/Service/Implement/StaffRoomSummaryServiceImpl.php::doJob; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php::checkParticipantHdId
     */
    public function getHdIdByStaffRoomId(array $staffRoomIds): array;

    /**
     * 通过教研室编号获取教研室名称
     * @param array $staffRoomIds
     * @return array
     */
    public function getNameByStaffRoomId(array $staffRoomIds): array;
}