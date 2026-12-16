<?php

namespace linlic\JsonRpc;

interface CourseServiceInterface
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
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => '-1', // string
     *     'system_id' => '-1', // string
     *     'menu_id' => '-1', // string
     * ];
     * 调用点: field-conf-center/app/Service/Implement/CourseConfServiceImpl.php:24（经 App\Integration\CourseRpcClient::getConfigs）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'detailSet' => null, // mixed
     * ];
     * 响应依据: 服务端实现: mooc-center/app/JsonRpc/CourseService.php; mooc-center/app/Service/Implement/CourseAddFormServiceImpl.php; mooc-center/app/Service/Implement/OperateSetServiceImpl.php；调用方读取字段: field-conf-center/app/Service/Implement/CourseConfServiceImpl.php::pageConf
     */
    public function getConfigs($params):array;

    /**
     * app功能字段
     * @param $params
     * @return array
     */
    public function getAppFields($params):array;

    /**
     * app功能配置
     * @param $params
     * @return array
     */
    public function getAppConfigs($params):array;

    /**
     * 机构端设置
     * @param $params
     * @return array
     */
    public function getSetConf($params):array;

    /**
     * 考试回调
     * @param $params
     * @return array
     */
    public function examCallback($params):array;

    /**
     * 获取课程章节数据-用于课程详情筛选数据
     * @param $params
     * @return array
     */
    public function getCourseChapterData($params):array;

    /**
     * 获取证书参数
     * @param $params
     * @return array
     */
    public function getCertificateParams($params):array;

    /**
     * 获取证书详情参数
     * @param $params
     * @return array
     */
    public function getCertificateDetail($params):array;

    /**
     * 消息注册
     * @param array $params
     * @return array
     */
    public function messageConfig(array $params):array;

    /**
     * 评价保存
     * @param array $params
     * @return bool
     */
    public function appraiseSave(array $params):bool;

    /**
     * 问卷保存
     * @param array $params
     * @return bool
     */
    public function surveyQuestionSave(array $params):bool;

    /**
     * 课程规则-数据汇总
     * @param string $orgId
     * @param array $menuId
     * @return array
     */
    public function getCourseRuleConf(string $orgId, array $menuId):array;

    /**
     * 数据汇总-字段接口
     * @param string $orgId
     * @param array $menuId
     * @return array
     */
    public function getCourseFieldConf(string $orgId, array $menuId):array;

    /**
     * 数据汇总-数据列表
     * @param string $orgId
     * @param array $businessId
     * @param array $fields
     * @return array
     */
    public function getCourseListDetail(string $orgId,array $businessId,array $fields):array;
}