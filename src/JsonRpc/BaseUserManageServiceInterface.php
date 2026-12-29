<?php

namespace linlic\JsonRpc;

/**
 * 基地人员管理 RPC接口
 */
interface BaseUserManageServiceInterface
{
    /**
     * 功能字段
     * @param array $params
     * @return array
     */
    public function moduleField(array $params):array;

    /**
     * 菜单配置
     * @param array $params
     * @return array
     */
    public function menuConfig(array $params):array;

    /**
     * 数据共享
     * @param array $params
     * @return array
     */
    public function shareData(array $params):array;

    /**
     * 机构设置
     * @param array $params
     * @return array
     */
    public function orgSet(array $params):array;

    /**
     * 流程回调
     *
     * @param array $params ['business_id' => 业务ID, 'status' => 审核状态]
     * @return bool
     */
    public function flowCallBack(array $params): bool;
}
