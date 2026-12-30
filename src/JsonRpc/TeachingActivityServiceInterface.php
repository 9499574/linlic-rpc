<?php
namespace linlic\JsonRpc;

interface TeachingActivityServiceInterface
{
    /**
     * 功能字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function getFields($params): array;

    /**
     * 功能配置
     * @return array
     */
    public function getConfigs(): array;

    /**
     * 数据共享
     * @return array
     */
    public function getMenuConfWhere(): array;

    /**
     * 获取设置配置
     *
     * @param array $params
     * @return array
     */
    public function getSettingConf(array $params): array;

    /**
     * 数据共享
     * @param array $params
     * @return array
     */
    public function getShareFields(array $params): array;
    /**
     * 获取活动类型
     * @param array $params
     * @return array
     */
    public function getActivityCategorys(array $params): array;
    /**
     * 获取指定活动类型的用户签到数据
     * @param array $params
     * @return array
     */
    public function getActivityCategoryUserSignData(array $params): array;
    /**
     * 请假回调接口
     * @param array $params
     * @return void
     */
    public function leaveCallBack(array $params): void;
    /**
     * 用户评价回调接口
     * @param array $params
     * @return void
     */
    public function userAssessCallBack(array $params): void;
    /**
     * 活动列表审批成功回调或退回回调
     * @param array $params
     * @return bool
     */
    public function actvitiyExamineCallBack(array $params): bool;
    /**
     * 活动管理请假审批成功回调或退回回调
     * @param array $params
     * @return bool
     */
    public function actvitiyAskExamineCallBack(array $params): bool;

    /**
     * 活动管理签到回调
     * @param array $params
     * @param $params['org_id'] 机构id
     * @param $params['system_id'] 系统id
     * @param $params['menu_id'] 菜单id
     * @param $params ['rule_sign_id'] 签到记录ID
     * @param $params ['business_id'] 业务ID活动模块对应activity_id
     * @param $params ['uid'] 人员ID
     * @param $params ['sign_type'] 签到类型1签到2签退
     * @param $params ['sign_time'] 签到时间
     * @return bool
     */
    public function signInCallBack(array $params): bool;

    /**
     * 活动指定人员签到验证
     * @param array $params
     * @param $params['uid'] 签到人员
     * @param $params['business_id'] 业务ID
     * @param $params ['config_id'] 活动配置ID
     * @return array
     */
    public function checkSignCallBack(array $params): array;
    /**
     * 出科考核接入教学活动人员统计信息
     * @param array $params
     * @return array
     */
    public function activityUserJoinStatis(array $params): array;
    /**
     * 出科考核接入教学活动人员是否完成
     * @param array $params
     * @return array
     */
    public function activityUserIsCompleted(array $params): array;
    /**
     * 轮转总览对接活动列表(指定人员活动信息)
     * @param array $params
     * @return array
     */
    public function cycleUserActivityList(array $params): array;

    /**
     * 消息字段
     * @param $params
     * @return array
     */
    public function messageConf($params): array;

    /**
     * 获取教学活动选项
     * @param array $whereCondition ['org_id' => 'xxxxxx', 'system_id' => 'xxxxxxx', 'menu_id' => 'xxxxxx']
     * @param array $columns 默认为['name', 'activity_id']
     * @param bool $formatToOptions 是否需要转换为下拉选项格式，true => [['label' => 'xxxxxx', 'value' => 'xxxxxx']], false则为查询原始数据集
     * @return array
     */
    public function getActivityOptions(array $whereCondition = [], array $columns = [], bool $formatToOptions = true): array;
    /*
     * 获取活动详情表单信息
     * */
    public function getActivityInfoData(array $params): array;
    /*
    * 活动审核流程配置增加用户类型
    * */
    public function getActivityExamineCustomUserType(array $params): array;
    //活动发布审核增加用户类型
    public function getActivityPublishExamineUserType(array $params): array;
    /**
     * 活动列表-rpc
     * @param array $params
     * @param $params['org_id'] 机构id
     * @param $params['menu_ids'] 菜单集合
     * @return array
     */
    public function getTeachingActivityList(array $params): array;
    //活动详情-rpc
    public function getTeachingActivityDetail($avtivity_ids): array;

    /**
     * 课程发布-rpc
     * @param array $params 二维数组（同一次请求所有数据的org_id、system_id、menu_id要相同）
     * @param $param['org_id'] 机构ID
     * @param $param['system_id'] 系统ID
     * @param $param['menu_id'] 菜单ID
     * @param $param['name'] 活动名称
     * @param $param['start_time'] 开始时间
     * @param $param['end_time'] 结束时间
     * @param $param['teaching_activity_type'] 活动类型
     * @param $param['teaching_activity_level'] 活动级别
     * @param $param['hd_id'] 科室ID
     * @param $param['base_id'] 基地ID
     * @param $param['teaching_activity_campus'] 院区ID
     * @param $param['intro'] 活动简介
     * @param $param['supervision_type'] 督导类型
     * @param $param['choice_room']  选择房间
     * @param $param['equipment']  设备
     * @param $param['consumable']  耗材
     * @param $param['user_object_users_config'] 用户类型人员配置(多个)
     * @param $param['schedule_class_config']  课程通知人员配置
     * @param $param['activity_annex_config'] 活动附件
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     [
     *         'org_id' => 'string', // string
     *         'system_id' => 'string', // string
     *         'menu_id' => 'string', // string
     *         'business_id' => 'string', // string
     *         'plan_id' => 'string', // string
     *         'plan_name' => '', // string
     *         'name' => '', // string
     *         'start_time' => '2026-01-01 00:00:00', // string
     *         'end_time' => '2026-01-01 00:00:00', // string
     *         'teaching_activity_type' => '', // string
     *         'teaching_activity_level' => '', // string
     *         'hd_id' => '', // string
     *         'base_id' => '', // string
     *         'teaching_activity_campus' => '', // string
     *         'intro' => '', // string
     *         'supervision_type' => '', // string
     *         'choice_room' => [
     *             'room_id' => 'string', // string
     *             'room_time_range' => [], // array
     *             'space_use_id' => 'string', // string
     *         ],
     *         'place' => '', // string
     *         'equipment' => '', // string
     *         'consumable' => '', // string
     *         'user_object_users_config' => [
     *             [
     *                 'user_object' => 'user_type_1', // string
     *                 'users' => [], // array
     *             ],
     *         ],
     *         'activity_annex_config' => [
     *             '<activity_annex_config_k>' => [
     *                 [
     *                     'resource_id' => 'string', // string
     *                     'name' => 'string', // string
     *                 ],
     *             ], //（动态键）
     *         ],
     *         'course_name' => '', // string
     *         'class_hour' => '', // string
     *         'filling_form_week_input107671' => 'string', // string
     *         'filling_form_type_select84297' => '', // string
     *     ],
     * ];
     * 调用点: skill-center/app/Service/Implement/CoursePlanArrangeCourseServiceImpl.php:284（经 App\Integration\TeachingActivityJsonRpcClient::coursePlanToTeachingActivity）; skill-center/app/Service/Implement/TimetableServiceImpl.php:2933（经 App\Integration\TeachingActivityJsonRpcClient::coursePlanToTeachingActivity）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'success', // string
     * ];
     * 响应依据: 服务端实现: teaching-activity-center/app/JsonRpc/TeachingActivityService.php; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php; teaching-activity-center/app/Service/Implement/OperateSetServiceImpl.php
     */
    public function coursePlanToTeachingActivity(array $params): array;

    /*
    * 获取教学活动相关配置字段内容-数据汇总
    * */
    public function getTeachingActivityRuleConf(string $orgId, array $menuId): array;

    /*
    * 获取教学活动字段内容-数据汇总
    * */
    public function getTeachingActivityFieldConf(string $orgId, array $menuId): array;

    /**
     * 获取教学活动列表详情-数据汇总
     */
    public function getTeachingActivityListDetail(string $orgId,array $businessId,array $fields):array;

    /**
     * 批量导入-校验rpc
     * @param array $params org_id system_id menu_id pre_params
     * @return array
     */
    public function validConfig(array $params): array;

    /**
     * 批量导入-模版rpc
     * @param array $params org_id system_id menu_id pre_params
     * @return array
     */
    public function templateConfig(array $params): array;

    /**
     * 批量导入-导入rpc
     * @param array $params org_id system_id menu_id pre_params
     * @return array
     */
    public function importData(array $params): array;

    /**
     * 表单统计功能字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function formFields($params): array;

    /**
     * 通过菜单id获取活动类型接口
     * @param array $params (params:string org_id array menu_ids)
     * @return array
     */
    public function getActivityCateByMenuIds(array $params): array;

    /**
     * 获取督导反馈需要的教学活动选项 $params string org_id string menu_id string standard_base_id string hd_id string type string start_time string end_time
     * @param array $params
     * @return array
     */
    public function getActivityOptionsForSupFdbk(array $params): array;

    /**
     * 获取活动类型科室次数设置
     * @param $params ['org_id'=>'','system_id'=>'','menu_id'=>'','hd_id'=>[]] hd_id可为空
     * @return array
     */
    public function getActivityKsNumSetData(array $params): array;

    /**
     * 机构设置配置
     * @param array $params
     * @return mixed
     */
    public function orgSetConf(array $params): array;

    /**
     * 获取用户活动类型科室次数
     * @param $params ['org_id'=>'','system_id'=>'','menu_id'=>'','user_gen_id'=>'','hd_id'=>[]] hd_id可为空
     * @return array
     */
    public function getUserActivityKsNumData(array $params): array;

    /**
     * 获取督导反馈需要的教学活动名称
     * @param array $params ['org_id'=>'','module_business_ids'=>[]]
     * @return array
     */
    public function getActivityNamesForSupFdbk(array $params): array;

    /**
     * 获取用户活动列表
     * @param $params ['org_id'=>'','system_id'=>'','menu_id'=>'','user_gen_id'=>'','hd_id'=>[]]
     * @return array
     */
    public function getUserActivityKsListData(array $params): array;

    //定制化获取一批制定科室人员的完成情况（签到阅读等）
    public function getUserActivitySituation($params): array;

    //统计某个人的活动配置完成项情况统计
    public function teachingFinishCase($params): array;
    //活动审核模块参数
    public function getActivityExamineFlowParams(array $params):array;
    //活动（请假）审核模块参数
    public function getLeaveActivityExamineFlowParams(array $params):array;

    /**
     * 活动列表和用户列表统计
     * @param $params
     * @return bool
     */
    public function activityAndUserAnalyze($params):bool;

    /**
     * 课程资源使用情况统计分析
     * @param $params
     * @return bool
     */
    public function classSourceUseAnalyze($params):bool;

    /**
     * 个人报告统计分析
     * @param $params
     * @return bool
     */
    public function personalReportAnalyze($params):bool;

    /**
     * 单位报告统计分析
     * @param $params
     * @return bool
     */
    public function unitReportAnalyze($params):bool;

    /**
     * 师资授课情况统计分析
     * @param $params
     * @return bool
     */
    public function teacherWorkingAnalyze($params):bool;

    /**
     * 向活动人员添加参与人
     * @param $params
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'activity_id' => 0, // int
     *     'user_type' => 'user_type_2', // string
     *     'uid_list' => [
     *         null, // mixed
     *     ], // array<string>（含 mixed 元素）
     *     'org_id' => 'string', // string
     * ];
     * 调用点: attendance-center/app/Service/Implement/OnSiteSignServiceImpl.php:1218（经 App\Integration\TeachingActivityRpcClient::addActivityUser）; attendance-center/app/Service/Implement/AttendanceRuleServiceImpl.php:1206（经 App\Integration\TeachingActivityRpcClient::addActivityUser）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: teaching-activity-center/app/JsonRpc/TeachingActivityService.php; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php
     * */
    public function addActivityUser($params):bool;

    /**
     * 数据初始化
     * @param array $params
     * @return bool
     */
    public function dataInit(array $params):bool;

    /**
     * 住培-入院教育数据初始化
     * @param array $params
     * @return bool
     */
    public function zpRyJyDataInit(array $params): bool;
    /**
     * 住培-入基地教育数据初始化
     * @param array $params
     * @return bool
     */
    public function zpRzJyDataInit(array $params): bool;
    /**
     * 住培-入科教育数据初始化
     * @param array $params
     * @return bool
     */
    public function zpRkJyDataInit(array $params): bool;
    /**
     * 教学活动数据初始化
     * @param array $params
     * @return bool
     */
    public function teachingActivityDataInit(array $params): bool;
    /**
     * 院级活动数据初始化
     * @param array $params
     * @return bool
     */
    public function collegeLevelActivityDataInit(array $params): bool;
    /**
     * 约课数据初始化
     * @param array $params
     * @return bool
     */
    public function scheduleClassDataInit(array $params): bool;

    /**
     * 教学活动未参与人员列表统计功能字段
     * @param $params
     * @return array
     */
    public function getNoJoinUserListFields(array $params): array;

    /**
     * 教学活动未参与人员列表统计功能配置
     * @param $params
     * @return array
     */
    public function getNoJoinUserListConf(array $params): array;

    /**
     * 获取教学活动参与次数
     * */
    public function getUserActivityCount(int $org_id,string $system_id,string $uid,string $start_date = '',string $end_date = ''): int;

    /**
     * 获取用户的教学活动列表
     * @return array
     */
    public function getUserActivities($params,$uid,$start_time = '',$end_time = ''): array;

    /**
     * 获取教学活动主表字段数据
     * @param array $activityIds
     * @param array $fields
     * @return array
     */
    public function getActivityListDataFields(array $activityIds,array $fields):array;


    /**
     * 海康门禁-根据当前时间获取活动编号集合
     * @param int $orgId
     * @return array
     */
    public function hkGetNowDaTeActivityIds(int $orgId):array;

    /**
     * 海康门禁-获取活动信息
     * 返回 开始、结束时间、房间编号、所有人员
     * @param string $activityId
     * @return array
     */
    public function hkGetActivityInfo(string $activityId): array;

    /**
     * 删除教学活动
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => 'string', // string
     *     'menu_id' => '', // string
     *     'whereRaw' => '', // string
     * ];
     * 调用点: skill-center/app/Service/Implement/TimetableServiceImpl.php:1560（经 App\Integration\TeachingActivityJsonRpcClient::delTeachingActivity）; skill-center/app/Service/Implement/TimetableServiceImpl.php:2865（经 App\Integration\TeachingActivityJsonRpcClient::delTeachingActivity）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'params error', // string
     * ];
     * 响应依据: 服务端实现: teaching-activity-center/app/JsonRpc/TeachingActivityService.php; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php
     */
    public function delTeachingActivity(array $params): array;

    /**
     * 获取课时统计 table fields
     * @param array $params
     * @return array
     */
    public function dailyStatisticsFields(array $params): array;

    /**
     * 导出活动评价表单数据（下载中心回调，business_id 为评价记录编号）
     * @param array $businessParams
     * @return array
     */
    public function exportFillFormData(array $businessParams): array;

    /**
     * 教学活动-督导-获取教学活动信息
     * @param string $activityId
     * @return array
     */
    public function supervisionGetTeachingActivityInfo(string $activityId): array;

    /**
     * 教学活动-督导-获取指定类型的用户集合
     * @param string $activityId
     * @param array $userType
     * @return array
     */
    public function getTeachingActivityUserTypeUserIds(string $activityId,array $userType): array;

    /**
     * 科室次数功能字段
     * @param array $params
     * @return array
     */
    public function getKsNumberFields(array $params): array;
}
