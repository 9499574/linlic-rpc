<?php

namespace linlic\JsonRpc;

interface UserSearchServiceInterface
{
    /**
     * 通过搜索条件获取用户
     * @param int $org_id
     * @param string $system_id
     * @param array $search_params
     * @param array $uidArr
     * @param bool $keyword_is_user
     * @return array
     */
    public function get(
        int $org_id,
        string $system_id,
        array $search_params,
        array $uidArr = [],
        bool $keyword_is_user = false
    ): array;


    /**
     * 通过where条件获取用户(列表查询方式)
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'orgId' => '', // string
     *     'systemId' => '', // string
     *     'ccmtvWhere' => '', // string
     *     'where' => '', // string
     *     'ridWhere' => '', // string
     *     'uidArr' => ['0'], // array<string>
     * ];
     * 调用点: field-conf-center/app/Service/Implement/CommonConfServiceImpl.php:568（经 App\Integration\UserSearchRpcClient::whereGet）; field-conf-center/app/Service/Implement/CommonHandleServiceImpl.php:770（经 App\Integration\UserSearchRpcClient::whereGet）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = ['0']; // array<string>
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserSearchService.php; user-center/app/Service/Implement/UserFieldServiceImpl.php
     */
    public function whereGet(array $params):array;


    /**
     * 获取主用户表条件筛选用户ID
     * @param int $org_id
     * @param string $where
     * @return array
     */
    public function getMainUserUid(int $org_id,string $where):array;

    /**
     * 通过手机号获取用户
     * @param int $orgId
     * @param string $mobPhone
     * @return array
     */
    public function getOrgMobPhoneUser(int $orgId,string $mobPhone):array;


    /**
     * 通过用户名获取用户编号
     * @param int $orgId
     * @param array $userName
     * @return array
     */
    public function getUserNameListByUserIds(int $orgId,array $userName):array;

    /**
     * 通过ccmtv用户编号获取用户编号
     * @param int $orgId
     * @param array $ccmtvUid
     * @return array
     */
    public function getCcmtvUidByUserIds(int $orgId,array $ccmtvUid):array;

    /**
     * 获取删除用户编号
     * @param int $orgId
     * @param array $userIds 如果为空则获取所有删除用户编号
     * @return array
     */
    public function getDeleteUserIds(int $orgId,array $userIds=[]):array;
}