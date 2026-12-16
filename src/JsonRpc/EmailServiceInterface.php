<?php

namespace linlic\JsonRpc;

interface EmailServiceInterface
{
    /**
     *  开通机构发送通知
     * @param $params
     *  send_name 开通机构人员姓名
     *  send_email 开通机构认邮箱号码
     *  org_name 机构名称
     *  org_domain 机构域名
     *  org_username 机构账号
     *  org_password 机构密码
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'send_name' => null, // mixed
     *     'send_email' => null, // mixed
     *     'org_name' => null, // mixed
     *     'org_domain' => '', // string
     *     'org_username' => null, // mixed
     *     'org_password' => null, // mixed
     *     'org_id' => null, // mixed
     * ];
     * 调用点: org-center/app/Listener/OrgCreatedListener.php:47（经 App\Integration\EmailJsonRpcClient::passSendMail）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => '发送成功', // string
     * ];
     * 响应依据: 服务端实现: message-center/app/JsonRpc/EmailService.php; message-center/app/Service/Implement/RobotServiceImpl.php
     */
    public function passSendMail(array $params):array;

    /**
     * 重置密码 发送邮件
     * @param array $params
     * send_name 点击重置密码人员姓名
     * send_email 点击重置密码人员邮箱号码
     * org_name 机构名称
     * org_domain 机构域名
     * org_username 机构账号
     * org_password 机构密码
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'send_name' => 'string', // string
     *     'send_email' => 'string', // string
     *     'org_name' => 'string', // string
     *     'org_domain' => '', // string
     *     'org_username' => 'string', // string
     *     'org_password' => 'string', // string
     * ];
     * 调用点: user-center/app/Service/Implement/UserServiceImpl.php:1192（经 App\Integration\EmailRpcClient::resetPassSendMail）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => '发送成功', // string
     * ];
     * 响应依据: 服务端实现: message-center/app/JsonRpc/EmailService.php; message-center/app/Service/Implement/RobotServiceImpl.php
     */
    public function resetPassSendMail(array $params):array;

    /**
     * 意见反馈 发送邮件
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'username' => 'string', // string
     *     'question_title' => '', // string
     *     'detail_link' => '', // string
     *     'platform_name' => '意见反馈', // string
     *     'date' => '', // string
     *     'send_email' => 'string', // string
     * ];
     * 调用点: feedback-center/app/Task/sendEmailTask.php:49（经 App\Integration\EmailJsonRpcClient::feedbackSendMail）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => '发送成功', // string
     * ];
     * 响应依据: 服务端实现: message-center/app/JsonRpc/EmailService.php
     */
    public function feedbackSendMail(array $params):array;
}