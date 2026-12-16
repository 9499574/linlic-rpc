<?php

namespace linlic\JsonRpc;

interface FormServiceInterface
{
    /**
     * 填报表单菜单配置
     * @param array $params
     * @return array
     */
    public function getFillingForms(array $params):array;

    /**
     * 获取填报表单
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'belong_to' => 2, // int
     * ];
     * 调用点: cycle-center/app/JsonRpc/GradTaskService.php:147（经 App\Integration\FormJsonRpcClient::fillingForms）; module-center/app/JsonRpc/ProjectItemService.php:86（经 App\Integration\FormJsonRpcClient::fillingForms）; module-center/app/JsonRpc/FinalAssessmentService.php:89（经 App\Integration\FormJsonRpcClient::fillingForms） 等共6处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'options' => null, // mixed
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php
     */
    public function fillingForms(array $params):array;

    /**
     * 获取填报表单字段
     * @param array $params 参数数组
     * @return array
     */
    public function getFillingFormFields(array $params):array;

    /**
     * 根据表单ID数组获取表单标题
     *
     * @param array $filling_form_template_id_arr
     * @param array $field
     * ```
     * example:
     * template_name // 模版名称
     * template_cate_id // 模版分类
     * full_score // 满分
     *
     * ```
     * @return array
     */
    public function getFillingFormNames(array $filling_form_template_id_arr, string $field = 'template_name',array $extends=[]): array;

    /**
     * 根据用户资料模板ID数组获取模板字段信息
     * @param array $filling_form_template_id_arr
     * @param array $colNameArr 表示要获取到的字段值数组
     * @param int $orgId
     * @param string $systemId
     * @param string $menuId
     * @return array
     */
    public function getPersonalDataTemplateNames(array $filling_form_template_id_arr,array $colNameArr= ['template_name'],int $orgId=-1, string $systemId = '', string $menuId = '',$fields=[]):array;

    /**
     * 根据用户资料模板ID数组获取模板字段信息(选项异步)
     * @param array $filling_form_template_id_arr
     * @param array $colNameArr
     * @param int $orgId
     * @param string $systemId
     * @param string $menuId
     * @return array
     */
    public function getPersonalDataTemplateNameAsyncDict(array $filling_form_template_id_arr,array $colNameArr= ['template_name'],int $orgId=-1, string $systemId = '', string $menuId = ''):array;

    /*
    * 根据个人资料表单的template_fields信息,提取出里面的字段信息
    */
    public function getPerDataFieldList(string $fieldArrJson):array;

    /**
     * 获取菜单配置查询条件
     * @param array $params ['field'=>'menu_conf','data'=>'613096948300275712'];data为field字段模块参数对应值
     * @return array|string ['menu_conf->filling_form_template_id','613096948300275712'];返回模块参数对应的查询条件
     */
    public function getMenuConfWhere(array $params):array|string;

    /**
     * 获取用户字段
     * @param array $params ['belong_to'=>1,'org_id'=>'-1'] belong_to:归属 1全局 2机构 org_id:机构id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'belong_to' => 2, // int
     *     'org_id' => '', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     * ];
     * 调用点: admission-center/app/JsonRpc/NxGraduationExamineAbstractService.php:226（经 App\Integration\FormJsonRpcClient::getUserFields）; admission-center/app/Library/MenuSettingListField.php:250（经 App\Integration\FormJsonRpcClient::getUserFields）; admission-center/app/Service/Implement/EnrollMenuConf.php:184（经 App\Integration\FormJsonRpcClient::getUserFields） 等共56处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'options' => [
     *             'label' => null, // mixed
     *             'name' => null, // mixed
     *             'optionItems' => null, // mixed
     *             'multiple' => null, // mixed
     *         ],
     *         'type' => null, // mixed
     *         'id' => null, // mixed
     *         'kind' => null, // mixed
     *         'kind_name' => null, // mixed
     *     ],
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php；调用方读取字段: cycle-center/app/JsonRpc/CycleViewDataRegisterService.php::registerWithStudentField; cycle-center/app/Service/Implement/CyclePlanServiceImpl.php::getEndSetForm
     */
    public function getUserFields(array $params): array;

    /**
     * 通过用户字段获取字段字典key
     * @param array $params ['belong_to'=>1,'org_id'=>'-1'] belong_to:归属 1全局 2机构 org_id:机构id
     * @param array $userField ['standard_base_id','sd_id']
     * @return array ['standard_base_id'=>'base_options']
     */
    public function getUserFieldDictKey(array $params, array $userField):array;

    /**
     * 通过表单ID获取字段字典KEY
     * @param array $filling_form_template_ids
     * @param array $userField
     * @return array ['standard_base_id'=>'base_options']
     */
    public function formIdGetUserFieldDictKey(array $filling_form_template_ids, array $userField):array;

    /**
     * 通过类别选项值获取填报表单
     *
     * @param string $org_id 机构id
     * @param string $option_value 表单类别
     * @param string $menuId 菜单ID
     * @param string $templateType 表单类型 1表单 2用户 3评价 4评分
     * @return array [['filling_form_template_id'=>'xxx','template_name'=>'xxx']]
     */
    public function getFillFormsByOptionValue(string $org_id, string $option_value, $menuId = '', int $templateType = 0): array;

    /**
     * 机构设置
     * @param array $params 参数数组
     * @return array
     */
    public function formSetConf(array $params):array;

    /**
     * 通过表单ID获取字典key
     * @param array $filling_form_template_id_arr
     * @return array ['user_status','user_sex','ask_type']
     */
    public function getFormDictKey(array $filling_form_template_id_arr):array;

    /**
     * 通过表单Id获取字段name和label
     * @param string $filling_form_template_id
     * @return array
     */
    public function getFieldsNameLabel(string $filling_form_template_id):array;

    /**
     * 通过表单Id获取字段
     * @param string $filling_form_template_id
     * @param int $orgId
     * @param string $systemId
     * @param string $menuId
     * @return array
     */
    public function getFields(string $filling_form_template_id,int $orgId, string $systemId, string $menuId):array;

    /**
     * 获取机构设置PRC接口
     * @param array $params
     * @return array
     */
    public function getOrgConf(array $params):array;

    /**
     * 获取用户表单多选字段
     * @param int $org_id
     * @return array
     */
    public function getFormMultipleField(int $org_id):array;

    /**
     * 获取用户表单日期字段
     * @param int $org_id
     * @param array $select_field
     * @return array
     */
    public function getFormDateField(int $org_id,array $select_field=[]):array;

    /**
     * 获取用户表单附件字段
     * @param int $org_id
     * @param array $select_field
     * @return array
     */
    public function getFormUploadField(int $org_id,array $select_field=[]):array;

    /**
     * 获取表单非字典字段
     * @param int $orgId
     * @param array $select_field
     * @return array
     */
    public function getFormNoDictField(int $orgId, array $select_field=[]):array;

    /**
     * 获取用户表单非字典选项
     * @param int $orgId
     * @param array $userField
     * @return array
     */
    public function getUserFieldNoDictOptions(int $orgId, array $userField):array;

    /**
     * 通过模板类别ID获取填报表单列表
     * @param string $template_cate_id
     * @param int $org_id
     * @param string $menu_id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'template_cate_id' => '', // string
     *     'org_id' => 0, // int
     *     'menu_id' => '', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/EnrollServiceImpl.php:187（经 App\Integration\FormJsonRpcClient::templateCateIdGetFormList）; admission-center/app/Service/Implement/EnrollServiceImpl.php:983（经 App\Integration\FormJsonRpcClient::templateCateIdGetFormList）; admission-center/app/Service/Implement/AdmissionExamUserServiceImpl.php:61（经 App\Integration\FormJsonRpcClient::templateCateIdGetFormList） 等共26处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'template_name' => null, // mixed
     *         'filling_form_template_id' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（supervision-center/app/Service/Implement/SupervisionFeedbackServiceImpl.php::addForm; supervision-center/app/Service/Implement/SurveyPublishServiceImpl.php::getAddForm; supervision-center/app/Service/Implement/VotePublishServiceImpl.php::getAddForm）；服务端实现: form-center/app/JsonRpc/FormService.php
     */
    public function templateCateIdGetFormList(string $template_cate_id, int $org_id,string $menu_id):array;

    /**
     * 获取表单模版类型
     * @param array $filling_form_template_id
     * @return array
     */
    public function getFormTemplateType(array $filling_form_template_id):array;

    /**
     * 获取用户字段,根据字段类型过滤
     *
     * @param array $params ['belong_to'=>1,'org_id'=>'-1'] belong_to:归属 1全局 2机构 org_id:机构id
     * @param array $filter ['filter'=>['field_type'=>['input','select']] 过滤,field_type:字段类型
     * @return array
     */
    public function getUserFieldsFilterByFieldType(array $params, array $filter): array;

    /**
     * 获取填报表单填写数据
     * @param string $filling_form_id 填报表单id
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $filling_form_id = ''; // string
     * 调用点: skill-center/app/Service/Implement/CallingAccessScoreServiceImpl.php:165（经 App\Integration\FormJsonRpcClient::getFillData）; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:12643（经 App\Integration\FormJsonRpcClient::getFillData）; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:16580（经 App\Integration\FormJsonRpcClient::getFillData） 等共4处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'additional_fields' => [
     *         'score' => null, // mixed
     *         'target_uid' => null, // mixed
     *     ],
     *     'org_id' => null, // mixed
     *     'system_id' => null, // mixed
     *     'menu_id' => null, // mixed
     *     'created_by' => null, // mixed
     *     'filling_form_template_id' => null, // mixed
     *     'callback' => [
     *         'rpc' => null, // mixed
     *         'params' => [
     *             'ticket' => null, // mixed
     *         ],
     *     ],
     * ];
     * 响应依据: 调用方读取字段（skill-center/app/Service/Implement/CallingAccessScoreServiceImpl.php::formScoreCallback）；服务端实现: form-center/app/JsonRpc/FormService.php
     */
    public function getFillData(string $filling_form_id):array;

    /**
     * 获取填报表单填写结果数据
     * @param array $filling_form_ids
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $filling_form_ids = ['']; // array<string>
     * 调用点: admission-center/app/Service/Implement/EnrollServiceImpl.php:1040（经 App\Integration\FormJsonRpcClient::getFillResultData）; admission-center/app/Service/Implement/AdmissionFrontDeskServiceImpl.php:1469（经 App\Integration\FormJsonRpcClient::getFillResultData）; mooc-center/app/Service/Implement/CourseDetailServiceImpl.php:1378（经 App\Integration\FormJsonRpcClient::getFillResultData） 等共13处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'filling_form_template_id' => null, // mixed
     *         'filling_fields' => null, // mixed
     *         'filling_form_id' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（supervision-center/app/Service/Implement/SupervisionFeedbackScoreServiceImpl.php::scoreCallBack; supervision-center/app/Service/Implement/SupervisionFeedbackRectifyServiceImpl.php::list; supervision-center/app/Service/Implement/SupervisionFeedbackRectifyServiceImpl.php::form 等共7处）；服务端实现: form-center/app/JsonRpc/FormService.php
     */
    public function getFillResultData(array $filling_form_ids):array;

    /**
     * 获取菜单对应的表单字段选项
     * @param array $menu_id_arr
     * @return array
     */
    public function getFieldsOptionsByMenuId(array $menu_id_arr):array;

    /**
     * 获取填报表单列表数据
     * @param array $params
     * @return array
     */
    public function getFormListData(array $params):array;


    /**
     * 填报表单内容临时文件迁移
     * @param array $formContent
     * @param string $orgId
     * @param string $uid
     * @param string $appName
     * @return array
     */
    public function formContentTempFileMigrate(array $formContent,string $orgId,string $uid,string $appName):array;

    /**
     * 获取表单模版
     * @param array $filling_form_template_id
     * @return array
     */
    public function getFormTemplateList(array $filling_form_template_id):array;

    /**
     * 表单填写字段处理 base64转resource_id
     * @param string $org_id 系统id
     * @param string $uid 用户id
     * @param array $filling_fields 表单填写字段
     * @param string $filling_form_template_id 表单模版id
     * @param array $filling_form_template 表单模版数据
     * @return array
     */
    public function getFillingFieldHandle(string $org_id,string $uid, array $filling_fields,string $filling_form_template_id,array $filling_form_template=[]): array;

    /**
     * 表单填写字段处理 resource_id转base64
     * @param array $filling_fields 表单填写字段
     * @param string $filling_form_template_id 表单模版id
     * @param array $filling_form_template 表单模版数据
     * @return array
     */
    public function fillingFieldResourceIdToBase64(array $filling_fields,string $filling_form_template_id,array $filling_form_template=[]):array;

    /**
     * 获取表单远程数据
     * @param array $params ['menu_id'=>"","system_id"=>"","user_range"=>[],"widget_type"=>""]
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'menu_id' => '', // string
     *     'system_id' => '', // string
     *     'user_range' => [], // array
     *     'widget_type' => 'user', // string
     *     'page' => 1, // int
     *     'limit' => 99999, // int
     * ];
     * 调用点: user-center/app/Service/Implement/UserBatchRpcServiceImpl.php:512（经 App\Integration\FormServiceClient::getWidgetOptions）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'list' => [], // array
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormServiceImpl.php
     */
    public function getWidgetOptions(array $params);

    /**
     * 添加表单数据(接口添加支持多条)
     * @param array $data
     * @return array
     */
    public function insertFormData(array $data):array;

    /**
     * 批量导出数据
     * @param array $businessParams
     * @return array
     */
    public function batchExportData(array $businessParams):array;

    /**
     * 获取表单填报生成PDF文件上传到OSS
     * @param array $params
     * @return bool
     */
    public function getFormFillingGeneratePDFToOssFile(array $params): bool;

    /**
     * 执行表单自定义处理
     * @param string $handler
     * @param array $params
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'handler' => 'SCSRMYJSKT', // string
     *     'params' => [
     *         'org_id' => '786313107839115264', // string
     *         'system_id' => '786315050300989440', // string
     *         'uid' => '', // string
     *         'add_from_id_list' => [
     *             [
     *                 'menu_id' => 'menu-844237828610408449-678977296396271616', // string
     *                 'form_template_id' => '844236766171910144', // string
     *             ],
     *         ],
     *     ],
     * ]
     * 调用点: user-center/app/Service/Custom/Scsrm.php:100（经 App\Integration\FormServiceClient::executeHandler）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => null, // mixed
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormServiceImpl.php
     */
    public function executeHandler(string $handler,array $params): array;

    /**
     * 查询表单是否已经存在
     * @param string $formId 表单id
     * @param string $uid 用户id
     * @param string $menuId 菜单id
     * @param string $systemId 系统id
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'formId' => '844236766171910144', // string
     *     'uid' => '', // string
     *     'menuId' => 'menu-844237828610408449-678977296396271616', // string
     *     'systemId' => '', // string
     * ]
     * 调用点: user-center/app/Service/Custom/Scsrm.php:78（经 App\Integration\FormServiceClient::isUserFormExist）; user-center/app/Service/Custom/Scsrm.php:79（经 App\Integration\FormServiceClient::isUserFormExist）; user-center/app/Service/Custom/Scsrm.php:80（经 App\Integration\FormServiceClient::isUserFormExist）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormServiceImpl.php）
     * */
    public function isUserFormExist($formId,$uid,$menuId,$systemId): bool;

    /**
     * 获取用户表单数据
     * @param int $orgId
     * @param array $templateIds
     * @return array
     */
    public function getUserOrgFormData(int $orgId,array $templateIds):array;

    /**
     * 用户表单初始化【开通系统复制机构系统表单】
     * @param array $data
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $data = [
     *     [
     *         'filling_form_template_id' => 'string', // string
     *         'org_id' => 0, // int
     *         'system_id' => -1, // int
     *         'menu_id' => '-1', // string
     *         'belong_to' => 2, // int
     *         'template_type' => 'string', // string
     *         'template_cate_id' => 'string', // string
     *         'template_name' => '', // string
     *         'template_fields' => 'string', // string
     *         'template_status' => 'string', // string
     *         'template_remark' => 'string', // string
     *         'full_score' => 0.0, // float
     *         'created_at' => '', // string
     *         'updated_at' => '', // string
     *         'created_by' => 0, // int
     *         'updated_by' => 0, // int
     *     ],
     * ];
     * 调用点: org-center/app/Service/Implement/SystemMenuInitServiceImpl.php:291（经 App\Integration\FormJsonRpcClient::orgUserFormInit）; org-center/app/Service/Implement/SystemMenuInitServiceImpl.php:404（经 App\Integration\FormJsonRpcClient::orgUserFormInit）; org-center/app/Service/Implement/SystemMenuInitServiceImpl.php:764（经 App\Integration\FormJsonRpcClient::orgUserFormInit）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = true; // bool
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormTemplateServiceImpl.php
     */
    public function orgUserFormInit(array $data):bool;

    /**
     * 根据表单ID获取表单内容【开通系统复制机构表单】
     * @param array $templateIds
     * @return array
     */
    public function getOrgFormData(array $templateIds):array;

    /**
     * 华西-培训计划要求数量
     * @param array $params
     * @return array
     */
    public function trainPlanRequireNums(array $params):array;

    /**
     * 获取填报表单数据
     * @param array $params int $orgId 当前机构ID int $systemId 系统ID string $menuId 菜单ID int $filling_form_template_id 表单模版ID array $form_field 需要表单字段 array $search_params 查询条件
     * @return array
     */
    public function getFillingFormData(array $params):array;

    /**
     * 获取选择填报表单
     * @param array $params
     * @param null $formTemplateId
     * @param string $type
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'params' => [
     *         'org_id' => 'string', // string
     *         'menu_id' => '', // string
     *         'filling_form_id' => '', // string
     *         'system_id' => '', // string
     *         'filling_form_template_id' => '', // string
     *         'uid' => '', // string
     *     ],
     *     'formTemplateId' => '', // string
     *     'type' => 'org', // string
     * ]
     * 调用点: module-center/app/Service/Implement/ProjectCenterServiceImpl.php:98（经 App\Integration\FormJsonRpcClient::getUseForm）; module-center/app/Service/Implement/FinalAssessmentServiceImpl.php:1612（经 App\Integration\FormJsonRpcClient::getUseForm）; skill-center/app/Service/Implement/CallingAccessScoreServiceImpl.php:128（经 App\Integration\FormJsonRpcClient::getUseForm） 等共8处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'system_manager_edit_btn' => null, // mixed
     *     'filling_fields' => null, // mixed
     *     'template_fields' => null, // mixed
     * ];
     * 响应依据: 服务端实现: form-center/app/JsonRpc/FormService.php; form-center/app/Service/Implement/FillingFormServiceImpl.php
     */
    public function getUseForm(array $params, $formTemplateId = null, string $type = ''): array;

    /**
     * 指定表单的填写数据修改（深圳第三人民医院定制化）
     * @param string $filling_form_id
     * @param array $data
     * @return void
     */
    public function updateFillingFieldsFormData(string $filling_form_id,array $data): void;

    /**
     * 获取督导反馈需要的教学活动计划类型（深圳第三人民医院定制化）
     * @param array $params
     * @return array
     */
    public function getActPlanCate(array $params) :array;
    /**
     * 获取督导反馈需要的教学活动计划选项（深圳第三人民医院定制化）
     * @param array $params
     * @return array
     */
    public function getActPlanOptions(array $params) :array;
    /**
     * 获取督导反馈需要的教学活动计划名称（深圳第三人民医院定制化）
     * @param array $params
     * @return array
     */
    public function getActPlanNames(array $params) :array;

    /**
     * 开通系统复制机构系统表单数据
     * @param array $templateIds
     * @return array
     */
    public function orgCopyFormData(array $templateIds):array;

    /**
     * 开通系统复制机构系统表单初始化
     * @param array $data
     * @return bool
     */
    public function orgCopyFormInit(array $data):bool;

    /**
     * 开通系统复制机构系统表单初始化（redis）
     * @param string $redisKey
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $redisKey = ''; // string
     * 调用点: org-center/app/Service/Implement/DataMigrateServiceImpl.php:394（经 App\Integration\FormJsonRpcClient::orgCopyFormInitRedis）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（form-center/app/JsonRpc/FormService.php）
     */
    public function orgCopyFormInitRedis(string $redisKey):bool;


}