<?php

namespace linlic\JsonRpc;

interface CyclePlanUserGenServiceInterface
{
    /**
     * 获取生成的数据
     * @param int $org_id
     * @param array $hd_id
     * @param array $uid
     * @param string $start_date
     * @param string $end_date
     * @param array $field
     * @param array $page
     * @param array $system_id
     * @param array $menu_id
     * @param array $params start_date,end_date搜索条件
     * @return array
     */
    public function getUserGenInfo(int $org_id,array $hd_id,array $uid,string $start_date,string $end_date,array $field=['*'],array $page=[],array $system_id=[],array $menu_id=[],array $params=[]):array;

    /**
     * 判断uid是否有轮转数据（包括历史和当前）
     * @param string $org_id 机构ID
     * @param string $uid 用户ID
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => '', // string
     *     'uid' => '', // string
     * ]
     * 调用点: attendance-center/app/Service/Implement/ApiPushServiceImpl.php:88（经 App\Integration\CycleViewJsonRpcClient::isCycleUser）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（cycle-center/app/JsonRpc/CyclePlanUserGenService.php）
     */
    public function hasCycleData(string $org_id, string $uid): bool;

    /**
     * 获取轮转生成表数据的编号
     * @param int $orgId
     * @param array $userIds
     * @return array
     */
    public function getUserGenIds(int $orgId,array $userIds):array;

    /**
     * 获取用户轮转简单信息
     * @param int $orgId
     * @param string $userId
     * @param string $start_date
     * @param string $end_date
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'orgId' => 0, // int
     *     'menu_id' => '', // string
     *     'userId' => '0', // string
     *     'start_date' => '', // string
     *     'end_date' => '', // string
     * ]
     * 调用点: user-center/app/Service/Implement/UserPortrayalServiceImpl.php:120（经 App\Integration\CyclePlanUserGenRpcClient::getUserPreviewInfo）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'ck_required' => [], // array
     *     'current_hd' => '', // string
     *     'current_enter_date' => '', // string
     *     'current_leave_date' => '', // string
     *     'total_count' => null, // mixed
     *     'leaved_count' => null, // mixed
     *     'start_date' => null, // mixed
     *     'end_date' => null, // mixed
     * ];
     * 响应依据: 服务端实现: cycle-center/app/JsonRpc/CyclePlanUserGenService.php; cycle-center/app/Service/Implement/CycleLeaveDeptItemServiceImpl.php
     */
    public function getUserPreviewInfo(int $orgId,string $menu_id,string $userId,string $start_date = '',string $end_date = ''):array;


    /**
     * 获取轮转生成表数据
     * @param int $orgId
     * @param array $genIds
     * @param array $fields
     * @return array
     */
    public function getGenListData(int $orgId,array $genIds,array $fields=['*']):array;


}