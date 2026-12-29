<?php

namespace linlic\JsonRpc;

/**
 * 清华长庚轮转考核 RPC接口
 */
interface QhcgCycleAssessServiceInterface
{
    /**
     * 功能字段
     * https://thoughts.aliyun.com/workspaces/656d4c93bc80e5001b7d0d9b/docs/65f121ddffa6570001c48c28
     * @param array $params
     * @return array
     */
    public function moduleField(array $params):array;

    /**
     * 菜单配置
     * https://thoughts.aliyun.com/workspaces/656d4c93bc80e5001b7d0d9b/docs/65f105eb5e119400015a55d2
     * @param array $params
     * @return array
     */
    public function menuConfig(array $params):array;


    /**
     * 数据共享
     * https://thoughts.aliyun.com/workspaces/656d4c93bc80e5001b7d0d9b/docs/65f13251ffa6570001c49a90
     * @param array $params
     * @return array
     */
    public function shareData(array $params):array;

    /**
     * 机构设置
     * https://thoughts.aliyun.com/workspaces/656d4c93bc80e5001b7d0d9b/docs/6606388b51244b0001850790
     * @param array $params
     * @return array
     */
    public function orgSet(array $params):array;

    /**
     * 流程回调
     *
     * @param array $params ['business_id' => 打分记录 qcas_id, 'status' => 审核状态]
     * @return bool
     */
    public function flowCallBack(array $params): bool;
}
