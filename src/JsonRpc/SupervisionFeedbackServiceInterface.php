<?php

namespace linlic\JsonRpc;

interface SupervisionFeedbackServiceInterface
{
    /**
     * 功能字段
     * @param $params
     * @return array
     */
    public function getFields($params):array;

    /**
     * 功能配置
     * @param $params
     * @return array
     */
    public function getConfigs($params):array;

    /**
     * 督导专家功能字段
     * @param $params
     * @return array
     */
    public function MyFields($params):array;

    /**
     * 督导专家菜单配置
     * @param $params
     * @return array
     */
    public function MyConfigs($params):array;

    //获取常量选择
    public function getConstOptions():array;

    /**
     * 打分回调
     * @param $params
     * @return void
     */
    public function scoreCallBack($params):void;

    /**
     * 消息注册配置
     * @param $params
     * @return array
     */
    public function messageConf($params):array;

    /**
     * 教学活动-督导-消息注册配置
     * @param array $params
     * @return array
     */
    public function teachingActivityMessageConf(array $params):array;

    /**
     * 详情导出数据
     * @param array $businessParams
     * @return array
     */
    public function detailExportData(array $businessParams):array;

    /**
     * 机构设置
     * @param $params
     * @return array
     */
    public function getSetConf($params): array;


    /**
     * 教学活动-督导-回调
     * @param array $params
     * @return bool
     */
    public function teachingActivityCallBack(array $params):bool;

}