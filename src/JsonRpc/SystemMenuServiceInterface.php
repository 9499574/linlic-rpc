<?php

namespace linlic\JsonRpc;

use JetBrains\PhpStorm\Deprecated;

interface SystemMenuServiceInterface
{
    /**
     * 通过基础菜单编号获取关联相同的菜单配置数据
     * @param int $org_id
     * @param array $menu_id
     * @param string $system_id
     * @return array
     */
    public function menuIdGetSystemModuleData(int $org_id,array $menu_id,string $system_id=''):array;

    /**
     * 通过系统编号获取系统关联的功能配置
     * @deprecated
     * @param $system_id
     * @param array $where
     * @param string $where_raw
     * @return array
     */
    public function getSystemModuleFunConf($system_id, array $where = [],string $where_raw=''): array;


    /**
     * 通过系统组件编号获取数据
     * @deprecated
     * @param array $system_module_id
     * @param array $where
     * @return array
     */
    public function systemModuleIdGetData(array $system_module_id, array $where = []): array;

    /**
     * 通过模块功能编号获取表数据
     * @param array $fun_id
     * @return array
     */
    public function moduleFunIdGetData(array $fun_id): array;

    /**
     * 通过菜单编号获取表数据
     * @param array $menu_id
     * @return array
     */
    public function menuIdGetData(array $menu_id): array;

    /**
     * 通过基础功能ID获取机构系统菜单列表
     * @deprecated
     * @param array $menu_id
     * @param $org_id
     * @param $system_id
     * @return array
     */
    public function baseMenuIdGetOrgSystemMenuList($org_id, $system_id, array $menu_id): array;

    /**
     * 获取机构菜单数据
     * @deprecated
     * @param int $org_id
     * @param array $select
     * @param array $where
     * @param string $where_raw
     * @return array
     */
    public function getOrgMenuList(int $org_id,array $select =['*'],array $where=[],string $where_raw=''):array;

    /**
     * 通过基础菜单id获取机构菜单
     * @param array $menu_id
     * @return array
     */
    public function getOrgMenuListByBaseMenuId(array $menu_id):array;

    /**
     * 获取用户系统菜单
     * @param int $org_id
     * @param string $system_id
     * @param int $uid
     * @param string $role_attr
     * @param array $user_role_menu
     * @param int $port
     * @param array $other_param
     * @return array
     */
    public function getUserSystemMenuList(int $org_id,string $system_id,int $uid,string $role_attr,array $user_role_menu,int $port,array $other_param=[]):array;

    /**
     * 获取用户菜单按钮列表
     * @param int $org_id
     * @param string $menu_id
     * @param int $uid
     * @param string $role_id
     * @param string $role_attr_id
     * @param string $channel_id
     * @param array $other_param
     * @return array
     */
    public function getUserMenuBtnList(int $org_id,string $menu_id,int $uid,string $role_id,string $role_attr_id,string $channel_id,array $other_param=[]):array;

    /**
     * 获取系统菜单数据
     * @param array $select
     * @param array $where
     * @param string $where_row
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'select' => ['new_menu_name'], // array<string>
     *     'where' => [
     *         'menu_id' => '', // string
     *         'org_id' => '', // string
     *         'base_menu_id' => '', // string
     *         'system_menu_status' => 1, // int
     *         'system_id' => '', // string
     *         'system_menu_id' => 'string', // string
     *         'pid' => '', // string
     *     ],
     *     'where_row' => '', // string
     * ]
     * 调用点: admission-center/app/Helper/functions.php:382; attendance-center/app/Helper/functions.php:603; cycle-center/app/Helper/functions.php:285 等共309处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'menu_conf' => [
     *             'global' => [
     *                 'fun_set' => [
     *                     'cycle_ks_type' => null, // mixed
     *                     'dept_type_leave_dept' => null, // mixed
     *                     'cycle_require_set' => null, // mixed
     *                 ],
     *             ],
     *             'in_dept_limit_set' => [
     *                 'in_dept_limit_set' => null, // mixed
     *             ],
     *             'out_dept_limit_set' => [
     *                 'out_dept_limit_set' => null, // mixed
     *             ],
     *             'topic_config' => [
     *                 'topic_switch' => [
     *                     'open_dimension' => null, // mixed
     *                 ],
     *             ],
     *         ],
     *         'base_menu_id' => null, // mixed
     *         'new_menu_name' => null, // mixed
     *         'menu_id' => null, // mixed
     *         'reliance_menu_id' => null, // mixed
     *         'system_id' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（cycle-center/app/Traits/CyclePlanTypeTrait.php::relianceMenuIdGetType; cycle-center/app/Traits/CyclePlanTypeTrait.php::relianceMenuIdGetKsKey; cycle-center/app/Traits/CyclePlanTypeTrait.php::relianceMenuIdGetCkType 等共37处）；服务端实现: org-center/app/JsonRpc/SystemMenuService.php; org-center/app/Service/Implement/SystemMenuServiceImpl.php
     */
    public function getSystemMenuData(array $select,array $where=[],string $where_row=''):array;

    /**
     * 获取菜单配置数据
     * @param int $org_id
     * @param string $menu_id
     * @param string $role_attr_id
     * @param string $channel_id
     * @param array $select
     * @param array $params
     * @return array
     */
    public function getMenuConf(int $org_id,string $menu_id,string $role_attr_id,string $channel_id,array $select=[],array $params=[]):array;

    /**
     * 获取系统菜单配置数据
     * @param int $org_id
     * @param string $menu_id
     * @param array $field
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'org_id' => 0, // int
     *     'menu_id' => '', // string
     *     'field' => ['menu_conf'], // array<string>（共1个元素示例；另有调用传入嵌套数组）
     * ]
     * 调用点: cycle-center/app/Traits/CyclePlanTypeTrait.php:21; cycle-center/app/Traits/CyclePlanTypeTrait.php:36; admission-center/app/JsonRpc/AdmissionManageService.php:1105（经 App\Integration\SystemMenuRpcClient::getSystemMenuConf） 等共347处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'menu_conf' => [
     *         'global' => [
     *             'fun_set' => [
     *                 'ks_mode' => null, // mixed
     *                 'cycle_ck_data_mode' => null, // mixed
     *                 'filling_form_template_id' => [], // array
     *                 'is_open_flow' => null, // mixed
     *                 'cycle_data_mode' => null, // mixed
     *                 'is_user_base_check' => null, // mixed
     *                 'rel_user_field' => null, // mixed
     *                 'user_field' => null, // mixed
     *                 'user_field_type' => null, // mixed
     *                 'activity_menu_set' => null, // mixed
     *                 'handler_key' => null, // mixed
     *                 'form_is_open_flow' => null, // mixed
     *                 'role_id' => null, // mixed
     *                 'is_open_cycle_ck' => null, // mixed
     *                 'cycle_ks_type' => null, // mixed
     *             ],
     *         ],
     *         'cycle_leave_dept_set' => [
     *             'cycle_leave_dept_set' => [
     *                 'use_ks' => null, // mixed
     *             ],
     *         ],
     *         'out_dept_limit_set' => [
     *             'out_dept_limit_set' => null, // mixed
     *         ],
     *         'tpl_require_content' => [
     *             'table' => null, // mixed
     *         ],
     *         'career_overview' => [
     *             'table' => null, // mixed
     *         ],
     *         'ks_list_user_detail_field' => [
     *             'table' => null, // mixed
     *         ],
     *         'tpl_require' => [
     *             'table' => null, // mixed
     *         ],
     *         'tpl_input' => [
     *             'table' => null, // mixed
     *         ],
     *         'indicator' => [
     *             'list' => null, // mixed
     *         ],
     *     ],
     *     'reliance_menu_id' => null, // mixed
     *     'base_menu_id' => null, // mixed
     *     'global' => [
     *         'fun_set' => [
     *             'user_year_field' => [], // array
     *             'cycle_data_mode' => null, // mixed
     *         ],
     *     ],
     *     'data_sharing' => null, // mixed
     *     'system_id' => null, // mixed
     *     'dormRecord' => null, // mixed
     * ];
     * 响应依据: 服务端实现: org-center/app/JsonRpc/SystemMenuService.php; org-center/app/Service/Implement/SystemMenuServiceImpl.php；调用方读取字段: cycle-center/app/Traits/LeaveDeptItemTrait.php::getUserInfoNew; cycle-center/app/Traits/LeaveDeptItemTrait.php::getUserCycleSituation
     */
    public function getSystemMenuConf(int $org_id,string $menu_id,array $field=[]):array;

    /**
     * 获取跳转按钮父级菜单ID
     * @param string $menu_id
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $menu_id = ''; // string
     * 调用点: admission-center/app/Service/Implement/EnrollPersonInfoServiceImpl.php:56（经 App\Integration\SystemMenuRpcClient::getJumpBtnIdParentMenuId）; attendance-center/app/Amqp/Consumer/AttendanceRuleDataConsumer.php:194（经 App\Integration\SystemMenuRpcClient::getJumpBtnIdParentMenuId）; attendance-center/app/Service/Implement/AttendanceRecordServiceImpl.php:308（经 App\Integration\SystemMenuRpcClient::getJumpBtnIdParentMenuId） 等共55处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（org-center/app/JsonRpc/SystemMenuService.php; org-center/app/Service/Implement/SystemMenuServiceImpl.php）
     */
    public function getJumpBtnIdParentMenuId(string $menu_id):string;

    /**
     * 获取菜单子菜单ID
     * @param string $menu_id
     * @return array
     */
    public function getMenuChildMenuId(string $menu_id):array;


    /**
     * 保存菜单配置数据
     * @param string $menu_id
     * @param array $menu_conf
     * @return bool
     */
    public function saveMenuConf(string $menu_id,array $menu_conf):bool;

    /**
     * 获取多个系统菜单配置数据
     * @param int $orgId
     * @param array $menuId
     * @param array $field
     * @return array
     */
    public function getSystemMenuConfArr(int $orgId, array $menuId, array $field=[]): array;
}