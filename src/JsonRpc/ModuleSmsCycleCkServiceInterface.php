<?php

namespace linlic\JsonRpc;

/**
 * 模块发送短信接口
 */
interface ModuleSmsCycleCkServiceInterface
{
    /**
     * 获取短信配置参数
     * @param int $orgId
     * @param string $menuId
     * @return array
     */
    public function getParams(int $orgId, string $menuId):array;

    /**
     * 获取模块数据
     * @param array $params
     * @return array
     */
    public function getData(array $params):array;
}