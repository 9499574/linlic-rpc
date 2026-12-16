<?php

namespace linlic\JsonRpc;

interface OperateServiceInterface
{
    /**
     * 根据用户编号返回用户姓名
     * @param array $uid 用户编号
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $uid = ['608730465050771456']; // array<string>
     * 调用点: dictionary-library/app/Traits/ServiceResolveTrait.php:35（经 App\Integration\OperateServiceClient::getUserName）; flow-center/app/Service/Implement/FlowRegisterServiceImpl.php:46（经 App\Integration\OperateJsonRpcClient::getUserName）; form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php:166（经 App\Integration\OperateJsonRpcClient::getUserName） 等共37处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     '<dynamic_key>' => null, // mixed（动态键）
     * ];
     * 响应依据: 调用方读取字段（form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php::list; org-center/app/Service/Implement/HospitalServiceImpl.php::getPageDataList; org-center/app/Service/Implement/MenuServiceImpl.php::listData 等共19处）；服务端实现: operate-center/app/JsonRpc/OperateService.php
     */
    public function getUserName(array $uid): array;

    /**
     * 获取用户信息
     * @param string $uid
     * @return array
     */
    public function getUserInfo(string $uid):array;
}