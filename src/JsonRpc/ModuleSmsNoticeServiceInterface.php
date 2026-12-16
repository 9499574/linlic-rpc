<?php

namespace linlic\JsonRpc;

interface ModuleSmsNoticeServiceInterface
{
    /**
     * 获取模块短信服务配置参数
     * @param int $orgId
     * @param string $menuId
     * @return array ['user_option'=>[['label'=>'','value'=>'']],'rule_option'=>[['label'=>'','value'=>'','children'=>[]]],'time_option'=>[['label'=>'','value'=>'']]]
     */
    public function getModuleConfigParams(int $orgId,string $menuId):array;


    /**
     * 获取模块短信服务过滤数据
     * @param array $params
     * @return array
     */
    public function getModuleFilterData(array $params):array;

    /**
     * 获取模块短信服务配置数据
     * @param int $orgId
     * @param int $systemId
     * @param array $menuIds
     * @return array
     */
    public function getModuleSmsConfData(int $orgId,int $systemId,array $menuIds):array;

    /**
     * 添加模块短信服务配置数据
     * @param array $data
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $data = [
     *     [
     *         'org_id' => 0, // int
     *         'system_id' => '', // string
     *         'menu_id' => 'string', // string
     *         'sms_register_id' => 'string', // string
     *         'notice_user' => 'string', // string
     *         'rule_conf' => 'string', // string
     *         'send_time' => '2026-01-01 00:00:00', // string
     *         'send_chance' => 'string', // string
     *         'send_minute' => 'string', // string
     *         'created_at' => '', // string
     *         'updated_at' => '', // string
     *         'created_by' => 0, // int
     *         'updated_by' => 0, // int
     *         'exec_time' => '2026-01-01 00:00:00', // string
     *     ],
     * ];
     * 调用点: org-center/app/Service/Implement/SystemMenuInitServiceImpl.php:504（经 App\Integration\ModuleSmsRpcClient::addModuleSmsConfData）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（message-center/app/JsonRpc/ModuleSmsNoticeService.php; message-center/app/Service/Implement/ModuleSmsConfServiceImpl.php）
     */
    public function addModuleSmsConfData(array $data):bool;
}