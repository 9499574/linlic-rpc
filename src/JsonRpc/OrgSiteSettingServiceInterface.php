<?php

namespace linlic\JsonRpc;
/**
 * 网站设置接口
 */
interface OrgSiteSettingServiceInterface
{
    /**
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $orgId = 0; // int
     * 调用点: user-center/app/Service/Implement/LoginServiceImpl.php:493（经 App\Integration\OrgSiteSettingJsonRpcClient::getConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'table_conf' => null, // mixed
     *     'watermark_enabled' => null, // mixed
     *     'site_title' => null, // mixed
     *     'login_logo' => [
     *         [
     *             'url' => null, // mixed
     *         ],
     *     ],
     * ];
     * 响应依据: 服务端实现: org-center/app/JsonRpc/OrgSiteSettingService.php; org-center/app/Service/Implement/SiteSettingServiceImpl.php；调用方读取字段: user-center/app/Service/Implement/LoginServiceImpl.php::getScanLoginInfo
     */
    public function getConf(int $orgId):array;
}