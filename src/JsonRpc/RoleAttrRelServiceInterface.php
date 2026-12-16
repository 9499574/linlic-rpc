<?php

namespace linlic\JsonRpc;

interface RoleAttrRelServiceInterface
{
    /**
     * 根据角色id获取角色属性ID
     * @param string $role_id
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $role_id = ''; // string
     * 调用点: org-center/app/Service/Implement/SystemMenuServiceImpl.php:362（经 App\Integration\RoleAttrRelJsonRpcClient::roleIdGetAttrId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = '-1'; // string
     * 响应依据: 服务端实现: user-center/app/JsonRpc/RoleAttrRelService.php; user-center/app/Service/Implement/RoleAttrRelServiceImpl.php
     */
    public function roleIdGetAttrId(string $role_id):string;

    /**
     * 获取机构系统已关联的数据
     * @param int $org_id
     * @param string $system_id
     * @return array
     */
    public function getSystemAllData(int $org_id,string $system_id):array;

    /**
     * 插入机构系统角色属性关联
     * @param array $data
     * @return void
     */
    public function insertRoleAttrRelation(array $data):void;
}