<?php

namespace linlic\JsonRpc;

interface ExamServiceInterface
{

    /**
     * 考试-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function examField($params):array;

    /**
     * 考试-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => null, // mixed
     * ];
     * 调用点: field-conf-center/app/Service/Implement/ExamConfServiceImpl.php:30（经 App\Integration\ExamRpcClient::examConf）; field-conf-center/app/Service/Implement/ExamConfServiceImpl.php:65（经 App\Integration\ExamRpcClient::examConf）; field-conf-center/app/Service/Implement/ExamUserServiceImpl.php:25（经 App\Integration\ExamRpcClient::examConf） 等共4处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'global' => [], // array
     *     'exempt_exam' => [], // array
     *     'add_exam' => [], // array
     *     'situation_list' => [], // array
     *     'monitor_list' => [], // array
     * ];
     * 响应依据: 服务端实现: exam_center/app/JsonRpc/ExamService.php; exam_center/app/JsonRpc/ExamAbstractService.php; exam_center/app/Service/Implement/ExamRegisterServiceImpl.php
     */
    public function examConf($params):array;

    /**
     * 考试-自动发布记录-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function examAutoPublishField($params):array;


    /**
     * 考试-考试详情-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function examSituationField($params):array;

    /**
     * 考试-考试详情-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function examSituationConf($params):array;

    //回收站功能字段
    public function examRecycleField($params):array;
    /**
     * 考试-特殊考试注册后获取参数地址-测试用
     * @param $params
     * @return array
     */
    public function examRegisterParams($params):array;

    /**
     * 根据轮转数据获取学生分数
     * @param $params
     * @return array
     */
    public function getLeaveDeptData($params):array;

    /**
     * 根据轮转数据获取学生参加考试详情
     * @param $params
     * @return array
     */
    public function getLeaveDeptDetailList($params):array;

    /**
     * 消息配置
     * @param $params
     * @return array
     */
    public function messageConf($params):array;

    /**
     * 获取试卷作答记录 key为试卷id
     * @param $params
     * @return array
     */
    public function getPaperAnswerCount($params):array;

    /**
     * 根据业务编号获取考试试卷题目内容
     * $params参数结构如下：business_id模块某业务编号这里特指paper_id试卷编号
     * [
     *    ["business_id" => "692476229400604673", "other_params" => ""],
     *    ["business_id" => "692476229400604674", "other_params" => ""],
     * ]
     * @return array
     * [
     *    ["business_id" => "692476229400604673", "ques_list"=[] ]
     *    ["business_id" => "692476229400604674", "ques_list"=>[] ],
     *  ]
     */
    public function getExamPaperQsRecord(array $params):array;

    /**
     * 根据业务编号批量获取用户作答试卷题目内容
     * $params参数结构如下：business_id模块某业务编号这里特指user_record_id
     * [
     *    ["business_id" => "692476229400604673", "other_params" => ""],
     *    ["business_id" => "692476229400604674", "other_params" => ""],
     * ]
     * @return array
     * [
     *    ["business_id" => "692476229400604673", "exam_score" => "100", "user_record_paper"=[] ]
     *    ["business_id" => "692476229400604674", "exam_score" => "80", "user_record_paper"=>[] ],
     *  ]
     */
    public function getUserPaperAnswerRecord(array $params):array;

    /*
     * 获取考试规则配置项
     * */
    public function getExamRuleConf(string $orgId, array $menuId): array;

    /**
     * 免考流程回调
     * @param array $params
     * @return bool
     */
    public function exemptExamFlowCallBack(array $params): bool;
    /**
     * 免考申请表单提交回调
     * @param array $params
     * @return array
     */
    public function exemptExamFormSubmitCallback(array $params): array;

    //获取常量选择
    public function getConstOptions():array;

    /**
     * 考试详情信息统计生成oss上json文件(AI 数据分析使用)
     * @param array $params
     * @return bool
     */
    public function getExamDetailToOssFile(array $params):bool;

    /**
     * 外部数据同步考试
     * @param array $params
     * @return array
     * */
    public function addExternalToExam(array $params):array;

    /**
     * 考试获取用户考试数据
     * @param array $params
     * @return array
     * */
    public function getExamUserRecordData(array $params): array;

    /**
     * 出科理论考试完成情况
     * @param array $params
     * @return array
     */
    public function ckTheoryFinishCase(array $params):array;


    /**
     * 机构端考试分类数据初始化
     * @param array $params
     * @return bool
     */
    public function cateDataInit(array $params):bool;

    /**
     * 年度考核平均分字段列表
     * @param array $params
     * * @return array
     * */
    public function averageListField(array $params):array;

    /**
     * 获取用户理论考试分数
     * @param array $uids
     * @param array $examIds
     * @param array $timeRange
     * @param array $menuIdArr
     * @return array
     */
    public function getUserExamScores(array $uids, array $examIds, array $timeRange, array $menuIdArr): array;

    /**
     * 考试未达标人员列表统计功能字段
     * @param $params
     * @return array
     */
    public function getFailedUserListFields(array $params): array;

    /**
     * 个人档案功能字段
     * @param $params
     * @return array
     */
    public function getPersonalProfileFields(array $params): array;

    /**
     * 获取 本院科室+考试名称 选项
     * @param string $orgId
     * @param string $systemId
     * @param string $menuId
     * @param array $select
     * @param array $where
     * @return array
     */
    public function getHdExamNameOptions(string $orgId, int $systemId, string $menuId, array $select = [], array $where = []): array;

    /**
     * 获取用户考试列表数据
     * 用户画像用
     * */
    public function getUserExams($params,$uid,$start_date = '',$end_date = ''): array;

    /**
     * 获取考试分类
     * */
    public function getExamCategory($params): array;

    /**
     * 成绩审核流程参数
     * @param array $params
     * @return array
     */
    public function gradeReviewFlowParams(array $params): array;

    /**
     * 成绩审核流程回调
     * @param array $params
     * @return bool
     */
    public function gradeReviewFlowCallBack(array $params): bool;

}