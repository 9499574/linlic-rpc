<?php

namespace linlic\JsonRpc;

interface CallingAccessServiceInterface
{
    /**
     * 叫号排考功能字段
     * @param array $params
     * @return array
     */
    public function moduleField(array $params): array;

    /**
     * 叫号排考菜单配置
     * @param array $params
     * @return array
     */
    public function menuConfig(array $params): array;

    /**
     * 考勤中心签到前校验考生的签到资格
     * @param array $params
     * @return array
     */
    public function checkSignCallBack(array $params): array;

    /**
     * 考勤中心签到成功后回写考生签到记录
     * @param array $params
     * @return bool
     */
    public function signInCallBack(array $params): bool;

    /**
     * 表单中心正式提交评分表后回写考官评分
     * @param array $params
     * @return bool
     */
    public function formScoreCallback(array $params): bool;

    /**
     * 叫号排考字典
     * @param array $params
     * @return array
     */
    public function orgSet(array $params): array;
}
