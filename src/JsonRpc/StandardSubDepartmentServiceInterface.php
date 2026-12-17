<?php

namespace linlic\JsonRpc;

/**
 * 标准亚专业接口
 */
interface StandardSubDepartmentServiceInterface
{
    /**
     * 根据亚专业id获取亚专业名称
     * @param array $sub_sd_ids ["1","2"]
     * @return array ["1"=>"亚专业名称","2"=>"亚专业名称"]
     */
    public function getSubSdName(array $sub_sd_ids):array;
}
