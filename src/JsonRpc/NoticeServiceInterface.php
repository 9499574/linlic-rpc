<?php

namespace linlic\JsonRpc;

interface NoticeServiceInterface
{
    /**
     * 获取公告管理列表字段数据
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function getFields(array $params): array;
    /**
     * 公告管理-功能配置
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function noticeConf($params):array;

    /**
     * 获取我的消息列表字段数据
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function getMyNoticeFields($params):array;

    /**
     * 推送消息
     * @param string $org_id
     * @param string $system_id
     * @param string $menu_id
     * @param string $notice_title 标题  如果想加其他内容 请自行拼接
     * @param string $push_time 推送时间。如果是定时推送，则需传推送时间；如果是立即推送则不要传该参数
     * @param string $push_content 内容
     * @param string $push_uid 推送人
     * @param array $push_object_value_uid 接收人 [5555,6666,7777]
     * @param array $special 特殊信息，暂不考虑
     * @return bool|string
     */
    public function sendMessage(
        string $org_id,
        string $system_id,
        string $menu_id,
        string $notice_title,
        string $push_time,
        string $push_content,
        string $push_uid,
        array $push_object_value_uid,
        array $special = []
    ): bool|string;

    /**
     * 根据消息中心配置 来推送不同的消息内容
     * @param string $org_id    机构ID
     * @param string $system_id 系统id
     * @param string $menu_id   菜单ID
     * @param string $push_uid  推送人uid
     * @param string $url   地址
     * @param array $url_params  地址参数
     * @param array $whereArr   和配置的rpc接口定义的字段名一样，比如['event_type'=>'add','user_object'=>['user'=>[1,2,3],'zjr'=>[4,5,6]],'module_field'=>["cate"=>'小讲课',"title"=>"标题","start_time"=>"2024-08-01 10:00:00"]]
     * @param array $special    特殊信息，暂不考虑
     * @return array code == 0成功，否则失败
     */
    public function modulePushNotice(string $org_id, string $system_id, string $menu_id, string $push_uid, string $url = '',array $url_params = [], array $whereArr = [], array $special = []): array;

    /**
     * 批量插入规则配置详情
     * @param array $data
     * @return bool
     */
    public function ruleInsertConfigDetail(array $data):bool;

    /**
     * 获取规则配置详情
     * @param array $select
     * @param array $where
     * @return array
     */
    public function getRuleConfigDetail(array $select,array $where):array;

    /**
     * 获取多条规则配置详情
     * @param array $select
     * @param array $where
     * @param array $pageParams
     * @param array $whereSpecial
     * @return array
     */
    public function getRuleConfigDetails(array $select,array $where,array $pageParams = [],array $whereSpecial = []):array;

    /**
     * 导出数据
     * @param array $businessParams
     * @return array
     */
    public function exportData(array $businessParams):array;

    /**
     * 获取规则配置详情数据
     * @param int $orgId
     * @param int $systemId
     * @param array $menuIds
     * @return mixed
     */
    public function getNoticeConfDetailData(int $orgId,int $systemId,array $menuIds):array;

    /**
     * 添加规则配置详情数据
     * @param array $data
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $data = [
     *     [
     *         'org_id' => '', // string
     *         'system_id' => '', // string
     *         'menu_id' => 'string', // string
     *         'title' => 'string', // string
     *         'event_type' => 'string', // string
     *         'user_object' => 'string', // string
     *         'config_content' => 'string', // string
     *         'set_time' => '2026-01-01 00:00:00', // string
     *         'created_at' => '', // string
     *         'updated_at' => '', // string
     *         'created_by' => 0, // int
     *         'updated_by' => 0, // int
     *     ],
     * ];
     * 调用点: org-center/app/Service/Implement/SystemMenuInitServiceImpl.php:474（经 App\Integration\NoticeJsonRpcClient::addNoticeConfDetailData）; org-center/app/Service/Implement/DataMigrateServiceImpl.php:727（经 App\Integration\NoticeJsonRpcClient::addNoticeConfDetailData）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（message-center/app/JsonRpc/NoticeService.php; message-center/app/Service/Implement/NoticeConfigDetailServiceImpl.php）
     */
    public function addNoticeConfDetailData(array $data):bool;

    /**
     * 根据内容推送消息
     * @param $params
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     *     'data' => [
     *         [
     *             'notice_title' => '出科申请未完成考核项提醒', // string
     *             'push_time' => '', // string
     *             'push_content' => '', // string
     *             'push_uid' => 'string', // string
     *             'push_object_value_uid' => [], // array
     *         ],
     *     ],
     * ];
     * 调用点: cycle-center/app/Service/Implement/CycleViewStudentServiceImpl.php:3961（经 App\Integration\NoticeJsonRpcClient::contentPushNotice）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: message-center/app/JsonRpc/NoticeService.php
     */
    public function contentPushNotice($params):bool;

    /**
     * 根据基础菜单ID获取规则配置数据
     * @param string $base_menu_id
     * @param array $select
     * @return array
     */
    public function getNoticeConfigByBaseMenuId(string $base_menu_id, array $select): array;

    /**
     * 根据业务ID删除待发送消息
     * @param string $org_id 机构Id
     * @param string $business_id 业务Id
     * @param string $config_id 消息注册表Id
     * @return bool
     */
    public function deleteWaitSendNoticeByBusiness(string $org_id, string $business_id, string $config_id): bool;

    /**
     * 根据业务ID获消息列表
     * @param string $org_id 机构Id
     * @param string $business_id 业务Id
     * @param string $config_id 消息注册表Id
     * @param array $select 字段
     * @return array
     */
    public function getNoticeListByBusiness(string $org_id, string $business_id, string $config_id, array $select): array;

}