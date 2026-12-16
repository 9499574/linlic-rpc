<?php

namespace linlic\JsonRpc;

interface FieldConfServiceInterface
{
    /**
     * 机构中心同步菜单配置参数
     * @param array $params
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'key' => '', // string
     * ];
     * 调用点: org-center/app/Service/Implement/SystemInitServiceImpl.php:150（经 App\Integration\FieldConfServiceClient::configInit）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: field-conf-center/app/JsonRpc/FieldConfService.php
     */
    public function ConfigInit(array $params):bool;

    /**
     * 获取菜单配置参数
     * @param string $menu_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $menu_id = ''; // string
     * 调用点: exam_center/app/Traits/ExamTrait.php:17（经 App\Integration\FieldConfJsonRpcClient::getMenuIdConf）; paper-center/app/Traits/ExamTrait.php:17（经 App\Integration\FieldConfJsonRpcClient::getMenuIdConf）; paper-center/app/Service/Implement/PaperServiceImpl.php:380（经 App\Integration\FieldConfJsonRpcClient::getMenuIdConf） 等共10处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'reliance_menu_id' => null, // mixed
     * ];
     * 响应依据: 调用方读取字段（exam_center/app/Traits/ExamTrait.php::getRelianceMenuId; paper-center/app/Traits/ExamTrait.php::getRelianceMenuId; paper-center/app/Service/Implement/PaperServiceImpl.php::get_list_exam 等共8处）；服务端实现: field-conf-center/app/JsonRpc/FieldConfService.php
     */
    public function getMenuIdConf(string $menu_id):array;

    /**
     * 获取跳转按钮ID的父级菜单id
     * @param string $menu_id
     * @return string
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $menu_id = ''; // string
     * 调用点: supervision-center/app/Service/Implement/SupervisionTaskAutoServiceImpl.php:452（经 App\Integration\FieldConfJsonRpcClient::getJumpBtnIdParentMenuId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 服务端实现: field-conf-center/app/JsonRpc/FieldConfService.php
     */
    public function getJumpBtnIdParentMenuId(string $menu_id):string;

    /*
    * 根据父级菜单，找到下面所有的跳转按钮的信息
    * $menu_id：单个菜单id 或者菜单id的数组 均可以
    */
    public function getParentMenuIdJumpBtnIds($menu_id):array;

    /**
     * 读取页面配置参数
     * @param string $serviceName App\Service\Implement\MoudleConfServiceImpl\getPageConf
     * @param array $params ['system_id'=>'','menu_id'=>'']
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'serviceName' => 'App\\Service\\Implement\\MoudleConfServiceImpl\\getPageConf', // string
     *     'params' => [
     *         'system_id' => '', // string
     *         'menu_id' => 'string', // string
     *         'role_attr_id' => 'string', // string
     *     ],
     * ]
     * 调用点: attendance-center/app/Service/Implement/AskLeaveServiceImpl.php:92（经 App\Integration\FieldConfJsonRpcClient::getPageConf）; cycle-center/app/Service/Implement/CycleBookServiceImpl.php:301（经 App\Integration\FieldConfJsonRpcClient::getPageConf）; cycle-center/app/Service/Implement/CycleBookServiceImpl.php:6025（经 App\Integration\FieldConfJsonRpcClient::getPageConf） 等共26处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'search_params' => null, // mixed
     *     'table_fields' => null, // mixed
     *     'table' => null, // mixed
     *     'module_configs' => null, // mixed
     *     'filter' => null, // mixed
     *     'func_conf' => [
     *         'score_detail_list' => [
     *             'score_exam_detail_filter' => null, // mixed
     *             'score_exam_detail_list' => null, // mixed
     *             'student_score_review_list_field' => null, // mixed
     *         ],
     *         'sign_detail_list' => [
     *             'one_click_sign_list' => null, // mixed
     *             'one_click_sign_filter' => null, // mixed
     *         ],
     *         '<dynamic_key>' => [
     *             '<dynamic_key>' => null, // mixed（动态键）
     *         ], //（动态键）
     *     ],
     *     'range' => null, // mixed
     * ];
     * 响应依据: 服务端实现: field-conf-center/app/JsonRpc/FieldConfService.php；调用方读取字段: attendance-center/app/Service/Implement/AskLeaveServiceImpl.php::stuAskLeaveList; cycle-center/app/Service/Implement/CycleBookServiceImpl.php::exportCycleBookListNewHandler
     */
    public function getPageConf(string $serviceName,array $params):array;

    /**
     * 依赖菜单ID获取相同关联菜单ID
     * @param string $system_id
     * @param string $reliance_menu_id
     * @return array
     */
    public function relianceMenuIdGetMenuId(string $system_id,string $reliance_menu_id):array;


    /**
     * 通过依赖菜单编号和基础菜单编号获取菜单编号
     * @param int $org_id
     * @param array $reliance_menu_id
     * @param string $base_menu_id
     * @param string $system_id
     * @return array
     */
    public function relianceMenuIdBaseMenuIdGetMenuId(int $org_id, array $reliance_menu_id, string $base_menu_id,string $system_id=''):array;
}