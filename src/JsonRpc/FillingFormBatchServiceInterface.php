<?php

namespace linlic\JsonRpc;

/**
 * 填报表单批量服务接口
 */
interface FillingFormBatchServiceInterface
{

    /**
     * 批量插入数据
     * @param string $orgId
     * @param string $uid
     * @param array $data
     * @return bool
     */
    public function batchInsert(string $orgId,string $uid,array $data):bool;

    /**
     * 批量删除并插入数据
     * @param string $orgId
     * @param string $uid
     * @param array $data
     * @param array $deleteWhere
     * @return bool
     */
    public function batchDeleteAndInsert(string $orgId,string $uid,array $data,array $deleteWhere):bool;

    /**
     * 批量插入数据(通过redis传输数据)
     * @param string $orgId
     * @param string $uid
     * @param string $redisKey
     * @return bool
     */
    public function redisBatchInsert(string $orgId,string $uid,string $redisKey):bool;

    /**
     * 批量删除并插入数据(通过redis传输数据)
     * @param string $orgId
     * @param string $uid
     * @param string $redisKey
     * @return bool
     */
    public function redisBatchDeleteAndInsert(string $orgId,string $uid,string $redisKey):bool;

    /**
     * 新增模板表单
     * @param $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     *     'template_cate_id' => 'activity_assess_appraise', // string
     *     'template_name' => 'string', // string
     *     'template_remark' => 'string', // string
     *     'template_type' => 'string', // string
     *     'created_by' => 'string', // string
     * ];
     * 调用点: teaching-activity-center/app/Service/Implement/ActivityDataInitServiceImpl.php:210（经 App\Integration\FillingFormBatchJsonRpcClient::addFormTemplate）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'filling_form_template_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FillingFormBatchService.php; form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php；调用方读取字段: teaching-activity-center/app/Service/Implement/ActivityDataInitServiceImpl.php::addFormTemplateAndJson
     */
    public function addFormTemplate($params): array;
    /**
     * 指定的表单内容修改
     * @param $params
     * @return void
     */
    public function formTemplateDesign($params): void;

}