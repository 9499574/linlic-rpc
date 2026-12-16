<?php

namespace linlic\JsonRpc;

interface ExcelTaskRpcServiceInterface
{
    public function getMainFields(array $params):array;

    public function getMainMenuConf(array $params):array;

    public function funConf(array $params):array;

    public function menuConf(array $params):array;

    /**
     * 获取主表数据
     * @param array $params
     * @return array
     */
    public function getExcelTaskList(array $params):array;


    /**
     * 流程回调
     * @param array $params
     * @return bool
     */
    public function flowCallback(array $params):bool;


    /**
     * 获取详情数据
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'excel_task_detail_id' => 'string', // string
     * ];
     * 调用点: field-conf-center/app/Service/Implement/ExcelTaskServiceImpl.php:37（经 App\Integration\ExcelTaskRpcClient::getDetailData）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'flow_status' => null, // mixed
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/ExcelTaskRpcService.php；调用方读取字段: field-conf-center/app/Service/Implement/ExcelTaskServiceImpl.php::pageConf
     */
    public function getDetailData(array $params):array;

    /**
     * 获取Excel任务解析列表数据
     * @param array $params
     * @return array
     */
    public function getExcelTaskParsedList(array $params):array;
}