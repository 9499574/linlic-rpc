<?php

namespace linlic\JsonRpc;

interface SkillAssessServiceInterface
{

    /**
     * 技能考核-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function skillAssessField($params):array;

    /**
     * 技能考核-配置字段
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => -1, // int
     * ];
     * 调用点: field-conf-center/app/Service/Implement/SkillAssessConfServiceImpl.php:28（经 App\Integration\SkillAssessRpcClient::skillAssessConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'global' => [], // array
     *     'add_skill_assess' => [], // array
     *     'score_detail_list' => [], // array
     *     'sign_detail_list' => [], // array
     *     'arrange_detail' => [], // array
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SkillAssessService.php; skill-center/app/JsonRpc/SkillAssessAbstractService.php
     */
    public function skillAssessConf($params):array;

    /**
     * 获取设置配置
     * @param array $params
     * @return array
     */
    public function getSetConf($params):array;


    /**
     * 表单打分数据入库
     * @param array $params
     * @return array
     */
    public function formScoreCallback($params):array;


    /**
     * 根据轮转数据获取学生分数
     * @param $params
     * @return array
     */
    public function getLeaveDeptData($params):array;

    /**
     * 根据轮转数据获取学生参加详情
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
     * 技能考核查看-模块字段-学生端
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function skillAssessViewField($params):array;

    /**
     * 技能考核查看-配置字段-学生端
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => -1, // int
     * ];
     * 调用点: field-conf-center/app/Service/Implement/SkillAssessViewConfServiceImpl.php:39（经 App\Integration\SkillAssessRpcClient::skillAssessViewConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'app_skill_assess' => [], // array
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SkillAssessService.php; skill-center/app/JsonRpc/SkillAssessAbstractService.php
     */
    public function skillAssessViewConf($params):array;

    /**
     * 技能考核查看-模块字段-考官端
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function skillAssessViewExaminerField($params):array;

    /**
     * 技能考核查看-配置字段-考官端
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => -1, // int
     * ];
     * 调用点: field-conf-center/app/Service/Implement/SkillAssessViewExaminerConfServiceImpl.php:28（经 App\Integration\SkillAssessRpcClient::skillAssessViewExaminerConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'app_skill_assess' => [], // array
     * ];
     * 响应依据: 服务端实现: skill-center/app/JsonRpc/SkillAssessService.php; skill-center/app/JsonRpc/SkillAssessAbstractService.php
     */
    public function skillAssessViewExaminerConf($params):array;

    /*
     * 技能考核规则配置项
     * */
    public function getSkillAssessRuleConf(string $orgId, array $menuId): array;

    /*
     *技能考核签到回调
     * */
    public function signInCallBack($params): bool;

    /**
     * 技能考核信息统计生成oss上json文件(AI 数据分析使用)
     * @param array $params
     * @return bool
     * */
    public function getSkillAssessAnalyzeToOssFile(array $params):bool;

    /**
     * 出科技能考试完成情况
     * @param array $params
     * @return array
     */
    public function ckSkillFinishCase(array $params):array;

    /**
     * 技能考核详情打分问题情况分析
     * @param array $params
     * @return bool
     * */
    public function getSkillAssessQuestionFormAnalyze(array $params):bool;

    /**
     * 获取用户技能考核分数
     * @param array $uids
     * @param array $skillAssessIds
     * @param array $timeRange
     * @param array $menuIdArr
     * @return array
     */
    public function getUserSkillAssessScores(array $uids, array $skillAssessIds, array $timeRange, array $menuIdArr): array;

    /**
     * 获取用户技能考核数据记录
     * @param array $params
     * @return array
     */
    public function getUserSkillAssessRecordData(array $params): array;

    /**
     * 获取考官评分详情导出文件列表缓存 Key
     * @param array $params
     * @return string
     */
    public function getScoreExamUserDetailExportFileList(array $params): string;


    /**
     * @param $select
     * @param $where
     * @param $pageParams
     * @return array
     */
    public function getUserSkillAssessAllScores( $select, $where, $pageParams = []): array;

    /**
     * 技能考核缺考人员列表统计功能字段
     * @param $params
     * @return array
     */
    public function getNoExamUserListFields(array $params): array;

    /**
     * 审核流程参数
     * @param array $params
     * @return array
     */
    public function flowParams(array $params): array;

    /**
     * 审核流程回调
     * @param array $params
     * @return bool
     */
    public function flowCallBack(array $params): bool;

}