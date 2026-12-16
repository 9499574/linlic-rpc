<?php

namespace linlic\JsonRpc;

interface RoleMenuServiceInterface
{
    /**
     * 获取机构角色关联的菜单
     * @param int $org_id
     * @param array $role_id
     * @return array
     */
    public function getSystemAllData(int $org_id,array $role_id):array;

    /**
     * 插入机构角色关联的菜单
     * @param array $data
     * @return void
     */
    public function insertRoleMenu(array $data):void;

    /**
     * 获取用户按钮ID集合
     * @param string $role_id
     * @param string $channel_id
     * @param string $menu_id
     * @return array
     */
    public function getRoleBtnId(string $role_id,string $channel_id,string $menu_id):array;


    /**
     * 获取用户菜单列表
     * @param int $orgId
     * @param int $uid
     * @param string $channelId
     * @param int $systemId
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'orgId' => 0, // int
     *     'uid' => 0, // int
     *     'channelId' => '', // string
     *     'systemId' => 0, // int
     * ]
     * 调用点: message-center/app/Service/Implement/TodoServiceImpl.php:76（经 App\Integration\RoleMenuJsonRpcClient::getUserMenuList）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = ['0']; // array<string>
     * 响应依据: 服务端实现: user-center/app/JsonRpc/RoleMenuService.php
     */
    public function getUserMenuList(int $orgId,int $uid,string $channelId,int $systemId=0):array;
}