<?php

namespace linlic\JsonRpc;

interface SmsServiceInterface
{
    /**
     * 忘记密码
     * @param string $phone
     * @param int $code
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'phone' => '', // string
     *     'code' => 0, // int
     * ]
     * 调用点: user-center/app/Service/Implement/PassServiceImpl.php:136（经 App\Integration\SmsRpcClient::forgotPassword）; user-center/app/Service/Implement/PassServiceImpl.php:184（经 App\Integration\SmsRpcClient::forgotPassword）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（message-center/app/JsonRpc/SmsService.php）
     */
    public function forgotPassword(string $phone, int $code):bool;

    /**
     * 发送短信
     *
     * @param string $phone 手机号
     * @param array $params 短信模版参数
     * @param string $templateCodeKey 模板key nacos配置中心message-center-sms.TemplateCodeList
     * @return bool
     * @user zhaodongsheng
     * @time 2024/7/8 下午1:57
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'phone' => '', // string
     *     'params' => [
     *         'code' => 0, // int
     *         'hosname' => 'string', // string
     *         'register_name' => 'string', // string
     *         'flow_status' => 'string', // string
     *     ],
     *     'templateCodeKey' => 'registeredForm', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/TouristServiceImpl.php:139（经 App\Integration\SmsJsonRpcClient::send）; form-center/app/Service/Implement/UserComprehensiveAssessmentServiceImpl.php:1436（经 App\Integration\SmsJsonRpcClient::send）; operate-center/app/Service/Implement/LoginServiceImpl.php:89（经 App\Integration\SmsJsonRpcClient::send） 等共7处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（message-center/app/JsonRpc/SmsService.php）
     */
    public function send(string $phone, array $params, string $templateCodeKey): bool;
}