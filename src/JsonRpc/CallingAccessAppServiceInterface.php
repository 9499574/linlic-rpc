<?php

namespace linlic\JsonRpc;

interface CallingAccessAppServiceInterface
{
    /**
     * 叫号排考移动端功能字段
     * @param array $params
     * @return array
     */
    public function moduleField(array $params): array;

    /**
     * 叫号排考移动端菜单配置
     * @param array $params
     * @return array
     */
    public function menuConfig(array $params): array;
}