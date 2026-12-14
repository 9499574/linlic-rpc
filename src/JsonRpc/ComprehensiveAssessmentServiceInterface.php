<?php

namespace linlic\JsonRpc;

interface ComprehensiveAssessmentServiceInterface
{
    /**
     * 功能字段
     *
     * @return array
     */
    public function getFields($params): array;

    /**
     * 功能配置
     *
     * @return array
     */
    public function getConfigs($params): array;

    /**
     * 数据共享
     *
     * @return array
     */
    public function getMenuConfWhere(array $params): array;

    /**
     * 机构端设置项配置
     */
    public function getSettingConf(array $params): array;

    /**
     * 表单中心保存表单后的回调
     */
    public function saveFormCallback(array $params): bool;

    /**
     * 流程参数
     */
    public function flowParams(array $params): array;

    /**
     * 流程回调
     */
    public function callBack(array $params): bool;

    /**
     * 流程人员类型
     */
    public function flowCustomUserType(array $params): array;

    /**
     * 获取出科百分比数据
     */
    public function getLeaveDeptPercentData($params): array;

    /**
     * 获取出科分数数据
     */
    public function getLeaveDeptScoreData($params): array;

    /**
     * 获取出科数量数据
     */
    public function getLeaveDeptNumData($params): array;

    /**
     * 导出详情数据
     * @param array $businessParams
     * @return array
     *
     */
    public function exportDetailData(array $businessParams):array;

    /**
     * 获取评估列表
     * @param array $params
     * @return array
     */
    public function getAssessList(array $params):array;

    /**
     * 综合评估消息注册 
     * @return array
     */
    public function caNoticeReg():array;

    /**
     * 获取访谈记录列表
     * @param array $params string org_id 系统id array reliance_menu_id 调用该rpc接口模块的依赖菜单id array student_uid_arr 学生uid数组 teacher_uid_arr 导师uid数组 limit 每页显示条数 page 当前页数
     * @return array
     */
    public function getInterviewsList(array $params):array;

    /**
     * 获取轮转生涯需要的雷达图
     * @param array $params sting org_id 系统id string uid 学生id menu_id_arr 综合评估菜单id数组
     * @return array
     */
    public function getRadarForCycleCareer(array $params):array;


   //根据条件获取评估记录
    public function getComprehensiveAssessList(array $params):array;

    /**
     * 综合评估完成情况
     * @param array $params {"org_id":"692476229400604673","menu_id":"menu-715928095764918273-692770740211326976","start_date":"2025-11-01","end_date":"2025-11-30","hd_id":"693464082071179264","uid":"760504013518630912","status":["submit","review"],"num":true,"score":true}
     * @return array {"status":{"submit":true,"review":true},"num":5,"score":99}
     */
    public function assessFinishCase(array $params):array;

    /**
     * 综合评估-表单填报汇总表注册接口
     * @param string $orgId
     * @param array $menuId
     * @return array
     */
    public function fillSummaryReg(string $orgId, array $menuId): array;

    /**
     * 甘肃妇幼-综合评估-表单填报汇总表注册接口
     * @param string $orgId
     * @param array $menuId
     * @return array
     */
    public function gsfyFillSummaryReg(string $orgId, array $menuId): array;

    /**
     * 获取综合评估科室得分统计
     * @param $params
     * @return bool
     */
    public function userCaKsScoreAnalyze($params):bool;

    /**
     * 获取综合评估填写内容统计
     * @param $params
     * @return bool
     */
    public function userCaFormContentAnalyze($params):bool;

    /**
     * 获取用户综合评估分数
     * @param array $params
     * @return array
     */
    public function getUserComprehensiveAssessmentScores(array $params): array;

    /**
     * 获取综合评估列表
     * @param array $params
     * @return array
     */
    public function getUserComprehensiveAssessmentList(array $params): array;

    /**
     * 获取单个用户综合评估数据
     * $params org_id system_id
     * */
    public function getUserScoreList($params,$uid,$start_date = '',$end_date = ''): array;

    /**
     * 获取出科考核要去评估数据
     * @param $params
     * @return array
     */
    public function getCkAssessData($params):array;
    /**
     * 根据评价人数组与被评价人数组获取评价记录
     * @param array $params org_id/menu_id/uids/target_uids 必填，start_date/end_date/submit_status/flow_status/select 可选
     * @return array
     */
    public function getAssessRecordsByPairs(array $params): array;

    /**
     * 获取导出表单数据
     * @param array $params
     * @return array
     */
    public function getExportFormData(array $params): array;
}