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