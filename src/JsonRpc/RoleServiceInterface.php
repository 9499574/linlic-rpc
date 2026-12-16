<?php

namespace linlic\JsonRpc;

interface RoleServiceInterface
{
    /**
     * 获取机构系统角色组
     *
     * @param int $org_id
     * @param string $system_id
     * @param string $id_key
     * @param string $name_key
     * @return array
     * @deprecated 请使用UserDictServiceInterface::getRoleGroupOptions
     */
    public function getRoleGroupList(int $org_id,string $system_id,string $id_key='role_id',string $name_key='role_name'):array;

    /**
     * 获取机构系统角色组初始化数据(系统初始化调用一次)
     * @param int $org_id
     * @param string $system_id
     * @return array
     * @deprecated 废弃
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'system_id' => '', // string
     * ]
     * 调用点: org-center/app/Service/Implement/SystemInitServiceImpl.php:103（经 App\Integration\RoleJsonRpcClient::getRoleGroupInitList）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '-1' => '-1', // string
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/RoleService.php
     */
    public function getRoleGroupInitList(int $org_id,string $system_id):array;

    /**
     * 获取机构系统角色
     *
     * @param int $org_id
     * @param string $system_id
     * @param string $id_key
     * @param string $name_key
     * @return array
     * @deprecated 请使用UserDictServiceInterface::getRoleListOptions
     */
    public function getRoleList(int $org_id,string $system_id,string $id_key='role_id',string $name_key='role_name'):array;

    /**
     * 根据角色组id获取角色id
     * @param array $role_id
     * @return array
     */
    public function topPidGetChildRoleId(array $role_id):array;

    /**
     * 根据角色ID获取角色数据
     * @param array $role_id
     * @param array $select
     * @return array
     */
    public function getRoleDataList(array $role_id,array $select=['role_id','role_name','pid','top_pid']):array;

    /**
     * 获取机构系统所有角色数据
     * @param int $org_id
     * @param string $system_id
     * @return array
     */
    public function getSystemAllData(int $org_id,string $system_id):array;

    /**
     * 获取机构系统角色数据
     * @param int $orgId
     * @return array
     */
    public function getOrgSystemRoleData(int $orgId):array;

    /**
     * 插入机构系统角色
     * @param array $data
     * @return void
     */
    public function insertRole(array $data):void;

    /**
     * 更新用户角色
     * @param array $params ["org_id"=>1,"uid"=>'123',"role_id"=>['1','2'],"is_delete"=>0]  is_delete=1表示删除之前的数据组数据，否则是追加数据，该字段不必传
     * @return array  code=0表示成功，code=1表示失败，msg表示失败原因
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     *     'uid' => null, // mixed
     *     'role_id' => null, // mixed
     *     'is_delete' => 0, // int
     * ];
     * 调用点: admission-center/app/Service/Implement/ReportManageServiceImpl.php:359（经 App\Integration\RoleJsonRpcClient::updateUserRole）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'success', // string
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/RoleService.php
     */
    public function updateUserRole(array $params):array;

    //功能配置（角色管理使用）
    public function getConfigs($params): array;
}