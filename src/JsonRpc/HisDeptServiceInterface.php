<?php

namespace linlic\JsonRpc;

/**
 * his部门接口
 */
interface HisDeptServiceInterface
{
    /**
     * 根据hdId获取hisInfo 返回his code和name
     * @param string $hdId
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $hdId = ''; // string
     * 调用点: cycle-center/app/Service/OpenApi/CycleInfoServiceImpl.php:75（经 App\Integration\HisDeptJsonRpcClient::getHisInfo）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'his_code' => null, // mixed
     *     'his_name' => null, // mixed
     * ];
     * 响应依据: 服务端实现: user-center/app/JsonRpc/HisDeptService.php；调用方读取字段: cycle-center/app/Service/OpenApi/CycleInfoServiceImpl.php::getStudentRotationTeacherInfo
     */
    public function getHisInfo(string $hdId):array;

    /**
     * 根据hdIds获取hisInfoData
     * @param array $hdIds
     * @return array
     */
    public function getHisInfoData(array $hdIds):array;


    /**
     * 根据sdIds获取hisInfoData
     * @param array $sdIds
     * @return array
     */
    public function getHisInfoDataSd(array $sdIds):array;

    /**
     * 根据sdId获取hisInfo 返回his code和name
     * @param string $sdId
     * @return array
     */
    public function getHisInfoSd(string $sdId):array;
}