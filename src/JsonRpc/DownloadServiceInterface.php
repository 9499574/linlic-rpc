<?php

namespace linlic\JsonRpc;

interface DownloadServiceInterface
{
    /**
     * 生成下载请求
     * @param string $userId 用户id
     * @param string $orgId 机构id
     * @param string $moduleName 模块名称，如 exam-center
     * @param string $fileName 需要生成的文件名称
     * @return string 返回下载请求id request_record_id
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'userId' => '', // string
     *     'orgId' => '', // string
     *     'moduleName' => 'apply_manage', // string
     *     'fileName' => '', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/ApplyManageServiceImpl.php:369（经 App\Integration\DownloadJsonRpc::handleRequest）; admission-center/app/Service/Implement/AdmissionInfoServiceImpl.php:656（经 App\Integration\DownloadJsonRpc::handleRequest）; admission-center/app/Service/Implement/EnrollServiceImpl.php:405（经 App\Integration\DownloadJsonRpc::handleRequest） 等共160处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/DownloadServiceImpl.php）
     */
    public function handleRequest(string $userId, string $orgId, string $moduleName, string $fileName):string;

    /**
     * 生成导出文件
     * $params参数结构如下
     * [
     *      ["header" => [["表头1",""表头2"]], "data" => [["数据1","数据2"]], "options" => ['mergeCells'=>['A1:B1'],'sheetName'=>'Sheet1','NumberFormat'=>[['column'=>'B','formate'=>'yyyy-mm-dd']]]],
     *      ["header" => [["表头3",""表头4"]], "data" => [["数据3","数据4"]], "options" => ['mergeCells'=>['A1:B1'],'sheetName'=>'Sheet2','NumberFormat'=>[['column'=>'B','formate'=>'yyyy-mm-dd']]]],
     * ]
     * $param中的元素个数代表sheet个数, 当只有一个元素时，按单个sheet表格文件处理， options可为空
     * @param string $requestRecordId 下载请求id
     * @param array $params
     * @return bool 是否生成成功
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'requestRecordId' => '', // string
     *     'params' => [
     *         [
     *             'header' => [
     *                 ['对应科室'], // array<string>
     *             ],
     *             'data' => [
     *                 [
     *                     null, // mixed
     *                     null, // mixed
     *                 ], // array<string>（含 mixed 元素）
     *             ],
     *             'options' => [
     *                 'sheetName' => 'Sheet1', // string
     *                 'NumberFormat' => null, // mixed
     *                 'mergeCells' => ['A6:Q6'], // array<string>
     *                 'textColor' => [
     *                     '<cellCoordinate>' => null, // mixed（动态键）
     *                 ],
     *             ],
     *         ],
     *     ],
     * ]
     * 调用点: admission-center/app/Service/Implement/ApplyManageServiceImpl.php:359（经 App\Integration\DownloadJsonRpc::generateFile）; admission-center/app/Service/Implement/AdmissionInfoServiceImpl.php:649（经 App\Integration\DownloadJsonRpc::generateFile）; admission-center/app/Service/Implement/EnrollServiceImpl.php:400（经 App\Integration\DownloadJsonRpc::generateFile） 等共132处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/DownloadServiceImpl.php
     */
    public function generateFile(string $requestRecordId, array $params):bool;


    /**
     * 生成导出文件 generateFile 参数 储存在redis内
     * @param string $requestRecordId
     * @param string $redisKey
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'requestRecordId' => '', // string
     *     'redisKey' => '', // string
     * ]
     * 调用点: cycle-center/app/Controller/IndexController.php:561（经 App\Integration\DownloadJsonRpc::generateFile）; cycle-center/app/Service/Implement/CycleViewStudentServiceImpl.php:2316（经 App\Integration\DownloadJsonRpc::generateFile）; cycle-center/app/Service/Implement/CycleRkServiceImpl.php:76（经 App\Integration\DownloadJsonRpc::generateFile） 等共28处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/DownloadServiceImpl.php
     */
    public function generateFileRedisKey(string $requestRecordId, string $redisKey):bool;


    /**
     * 生成PDF、Word文件
     * $businessParams参数结构如下：business_id模块某业务编号 file_name导出文件名（不要加具体后缀）
     * [
     *      ["business_id" => "692476229400604673", "file_name" => "张三作答成绩"], //可继续增加业务模块参数
     *      ["business_id" => "692476229400604674", "file_name" => "李四作答成绩"],
     * ]
     * @param array $businessParams
     * @param string $businessRpc 获取业务模块数据体的rpc接口
     * @param string $moduleName  模块名称一般为APP_NAME
     * @param string $moduleKey  使用的静态资源key标识 不可重复 (在资源中心DownloadServiceImpl->getModuleHtml()方法中创建自己模块的静态资源模板)
     * @param string $fileType  导出资源类型 word|pdf  小写
     * @param string $compressName 多业务资源时压缩文件的名称（可以不传，为空时默认使用第一个业务的文件名称）
     * @return bool 是否生成成功
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'businessParams' => [
     *         [
     *             'business_id' => '', // string
     *             'file_name' => 'string', // string
     *             'system_id' => 'string', // string
     *             'menu_id' => 'string', // string
     *             'type' => 0, // int
     *             'fileType' => 'string', // string
     *             'has_answer' => null, // mixed
     *             'export_resource_ids' => [], // array
     *             'is_dir' => 1, // int
     *             'is_dir_name' => 0, // int
     *             'org_id' => 'string', // string
     *             'role_attr_id' => 'string', // string
     *             'is_activity_annex' => null, // mixed
     *         ],
     *     ],
     *     'businessRpc' => 'linlic\\JsonRpc\\NxGraduationExamineService\\exportMyPdf', // string
     *     'moduleName' => '', // string
     *     'moduleKey' => '', // string
     *     'fileType' => 'pdf', // string
     *     'compressName' => '', // string
     * ]
     * 调用点: admission-center/app/Service/Implement/NxGraduationExamineServiceImpl.php:534（经 App\Integration\DownloadJsonRpc::generatePdfWordFileRequest）; cycle-center/app/Service/Implement/GradTaskServiceImpl.php:1324（经 App\Integration\DownloadJsonRpc::generatePdfWordFileRequest）; cycle-center/app/Service/Implement/CycleCareerServiceImpl.php:420（经 App\Integration\DownloadJsonRpc::generatePdfWordFileRequest） 等共18处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/DownloadServiceImpl.php
     */
    public function generatePdfWordFileRequest(array $businessParams, string $businessRpc, string $moduleName,string $moduleKey, string $fileType, string $compressName=''):bool;

    /**
     * 生成ZIP文件
     * [
     *      "org_id"=>"100000",
     *      "uid"=>"1000",
     *      "module_name"=>"exam_plan",
     *      "file_name"=>"xxx.zip",
     *      "rpc_url"=>"linlic\JsonRpc\xxxServiceInterface\getData",
     *      "rpc_params"=>[
     *          "这里是请求rpc url的参数，根据模块所需编写"
     *      ]
     * ]
     * @param array $params
     * @return bool true 弹出下载中心
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'uid' => 'string', // string
     *     'org_id' => 'string', // string
     *     'module_name' => 'exam_plan_detail', // string
     *     'file_name' => '', // string
     *     'rpc_url' => 'linlic\\JsonRpc\\ExamPlanDetailService\\getExportFileList', // string
     *     'rpc_params' => [
     *         'filling_form_ids' => [], // array
     *         'uid' => '', // string
     *         'org_id' => '', // string
     *         'apply_ids' => [], // array
     *         'sup_fdbk_ids' => [], // array
     *     ],
     * ];
     * 调用点: admission-center/app/Service/Implement/ExamPlanDetailServiceImpl.php:360（经 App\Integration\DownloadJsonRpc::generateZipFileRequest）; skill-center/app/Service/Implement/SkillAssessServiceImpl.php:7308（经 App\Integration\DownloadJsonRpc::generateZipFileRequest）; supervision-center/app/Service/Implement/SupervisionTaskServiceImpl.php:1212（经 App\Integration\DownloadJsonRpcClient::generateZipFileRequest） 等共4处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/GenerateZipFileServiceImpl.php
     */
    public function generateZipFileRequest(array $params):bool;


    /**
     * 更新下载请求
     * @param int $request_record_id download_request_records表业务ID
     * @param array $data generated_file_endpoint generated_file_url  generated_file_size
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'request_record_id' => 0, // int
     *     'data' => [
     *         'generated_file_endpoint' => 'https://\' . $bucket . \'.\' . $endpoint . \'/', // string
     *         'generated_file_url' => '', // string
     *         'generated_file_size' => 0, // int
     *     ],
     * ]
     * 调用点: supervision-center/app/Service/Implement/SurveyPublishServiceImpl.php:1663（经 App\Integration\DownloadJsonRpcClient::updateDownloadRequest）; teaching-activity-center/app/Service/Implement/TeachingActivityServiceImpl.php:12306（经 App\Integration\DownloadJsonRpc::updateDownloadRequest）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/DownloadServiceImpl.php）
     */
    public function updateDownloadRequest(int $request_record_id,array $data):bool;


    /**
     * 生成压缩文件 根据URL列表
     * @param int $request_record_id
     * @param array $data [{name:'1.pdf',url:'',resource_id:''}]
     * @return bool
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'request_record_id' => 0, // int
     *     'data' => [
     *         [
     *             'folder' => null, // mixed
     *         ],
     *     ],
     * ]
     * 调用点: form-center/app/Service/Implement/BatchExportFormFileUCAServiceImpl.php:152（经 App\Integration\DownloadJsonRpc::generateFileUrlZip）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = false; // bool
     * 响应依据: 实现方法返回类型声明（resource-center/app/JsonRpc/DownloadService.php; resource-center/app/Service/Implement/GenerateZipFileServiceImpl.php; resource-center/app/Service/Implement/DownloadServiceImpl.php）
     */
    public function generateFileUrlZip(int $request_record_id,array $data):bool;
}