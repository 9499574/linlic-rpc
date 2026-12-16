<?php

namespace linlic\JsonRpc;

interface UserInfoServiceInterface
{
    /**
     * 更新用户信息字段(与之前的数据进行合并)
     * @param int $uid
     * @param array $data ['a'=>1,'b'=>[1,2,3]]
     * @return bool
     */
    public function updateUserInfoField(int $uid,array $data):bool;


    /**
     * 批量更新用户字段
     * @param array $data [['uid'=>1,'data'=>['a'=>1,'b'=>2]],['uid'=>2,'data'=>['a'=>1,'b'=>2]]]
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $data = [
     *     [
     *         'uid' => '', // string
     *         'data' => [
     *             '<key>' => null, // mixed（动态键）
     *             'cycle_plan_update_time' => '', // string
     *             '<field>' => 'string', // string（动态键）
     *             '<cycleStartField>' => '', // string（动态键）
     *             '<cycleEndField>' => '', // string（动态键）
     *         ],
     *     ],
     * ];
     * 调用点: cycle-center/app/Job/CycleEndUpdateUserStatusJobClass.php:129（经 App\Integration\UserInfoRpcClient::batchUpdateUserInfoField）; cycle-center/app/Job/UpdateUserInfoJobClass.php:66（经 App\Integration\UserInfoRpcClient::batchUpdateUserInfoField）; cycle-center/app/Service/Implement/CyclePlanAddService.php:244（经 App\Integration\UserInfoRpcClient::batchUpdateUserInfoField） 等共4处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserInfoService.php
     */
    public function batchUpdateUserInfoField(array $data):bool;


    /**
     * 更新CCMTV用户信息
     * @param int $uid
     * @param array $data ['user_name'=>"",'true_name'=>""]
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'uid' => 0, // int
     *     'data' => [
     *         'user_name' => 'string', // string
     *     ],
     * ]
     * 调用点: admission-center/app/Amqp/Consumer/ReportManageAddUserNxwjwConsumer.php:122（经 App\Integration\UserInfoJsonRpcClient::updateCCMTVUserInfo）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserInfoService.php; user-center/app/Service/Implement/UserServiceImpl.php
     */
    public function updateCCMTVUserInfo(int $uid, array $data):bool;

    /**
     * 获取用户编辑详情数据
     * @param int $uid
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $uid = 0; // int
     * 调用点: admission-center/app/Amqp/Consumer/ReportManageAddUserNxwjwConsumer.php:72（经 App\Integration\UserInfoJsonRpcClient::getUserDetail）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'sex' => null, // mixed
     *     'user_type_name' => null, // mixed
     *     'org_name' => null, // mixed
     *     'true_name' => null, // mixed
     *     'avatar' => [], // array
     *     'mobphone' => null, // mixed
     *     'form_val_arr' => [
     *         'hd_id' => null, // mixed
     *         'id_number' => null, // mixed
     *         'mobphone' => null, // mixed
     *         'id_card_no' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/UserInfoService.php; user-center/app/Service/Implement/UserServiceImpl.php；调用方读取字段: admission-center/app/Amqp/Consumer/ReportManageAddUserNxwjwConsumer.php::handle
     */
    public function getUserDetail(int $uid):array;
}