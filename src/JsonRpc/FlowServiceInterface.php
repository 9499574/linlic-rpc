<?php

namespace linlic\JsonRpc;

interface FlowServiceInterface extends BaseModuleServiceInterface
{
    /**
     * 获取流程节点人员列表
     * @param array $flowIds
     * @return array
     */
    public function getFlowNodeUserList(array $flowIds):array;

    /**
     * 获取流程日志列表
     * @param array $flowIds
     * @return array
     */
    public function getFlowLogList(array $flowIds):array;


    /**
     * 获取业务表单评分
     * @param array $flowIds
     * @return array key flowId total累加总分 node_avg节点平均分 avg_total节点平均分 avg_total_avg节点平均平均分 person_avg 个人平均分
     */
    public function getBusinessFormScore(array $flowIds):array;


    /**
     * 获取流程表单内容(包含业务表单和流程表单)
     * @param array $flowIds
     * @return array
     */
    public function getFlowFormContent(array $flowIds):array;

    /**
     * 获取流程审核参数-用于模块接入审核-在模块进行审核流程
     * @param array $flowIds
     * @param int $uid
     * @param bool $openForcedReturn 是否开启强制退回
     * @return array
     */
    public function getFlowVerifyParams(array $flowIds,int $uid,bool $openForcedReturn=false):array;

    /**
     * 流程监控字段
     * @param array $params
     * @return array
     */
    public function getMonitorField(array $params):array;


    /**
     * 获取流程当前审核人姓名
     * @param int $orgId
     * @param array $flowIds
     * @return array ['flow_id'=>"人员名称1，人员名称2"]
     */
    public function getCurrentAuditUsers(int $orgId,array $flowIds):array;
}