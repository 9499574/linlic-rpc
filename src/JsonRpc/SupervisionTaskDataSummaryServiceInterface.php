<?php

namespace linlic\JsonRpc;

/**
 * 督导任务数据汇总
 */
interface SupervisionTaskDataSummaryServiceInterface
{
    /**
     * 获取规则配置
     * @param string $orgId 机构id
     * @param array $menuId 菜单id
     * @return array
     */
    public function getRuleConf(string $orgId, array $menuId): array;

    /**
     * 获取字段配置
     * @param string $orgId 机构id
     * @param array $menuId 菜单id
     * @return array
     */
    public function getFieldConf(string $orgId, array $menuId): array;

    /**
     * 获取列表详情
     * @param string $orgId 机构id
     * @param array $businessId 业务id
     * @param array $fields 字段
     * @return array
     */
    public function getListDetail(string $orgId, array $businessId, array $fields): array;
}
