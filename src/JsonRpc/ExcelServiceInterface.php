<?php

namespace linlic\JsonRpc;

interface ExcelServiceInterface
{
    /**
     * 下载excel文件
     * @param array $userInfo ['uid'=>1111,'org_id'=>1111]
     * @param string $fileName aaaa.xlxs
     * @param array $header [["表头1",""表头2"]]
     * @param array $data [["数据1","数据2"]]
     * @param array $options ['mergeCells'=>['A1:B1'],'sheetName'=>'Sheet1','NumberFormat'=>[['column'=>'B','formate'=>'yyyy-mm-dd']]]
     * @return array
     */
    public function export(array $userInfo,string $fileName,array $header,array $data,array $options=[]):array;

    /**
     * 下载excel文件
     * 多sheet
     * @param array $userInfo
     * @param string $fileName
     * @param array $params [['header'=>[],'data'=>[],'options'=>[]],['header'=>[],'data'=>[],'options'=>[]]]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'userInfo' => [
     *         'uid' => '', // string
     *         'org_id' => '', // string
     *     ],
     *     'fileName' => '轮转排班结果.xlsx', // string
     *     'params' => [
     *         [
     *             'header' => [
     *                 ['客户名称', '机构名称', '机构类型', '机构状态', '机构域名', '管理员账号'], // array<string>（共15种实际取值示例）
     *             ],
     *             'data' => [
     *                 [
     *                     '', // string
     *                     null, // mixed
     *                     null, // mixed
     *                     null, // mixed
     *                     null, // mixed
     *                     null, // mixed
     *                     '', // string
     *                     null, // mixed
     *                     // ...（其余元素省略）
     *                 ], // array<string>（含 mixed 元素）
     *             ],
     *             'options' => [
     *                 'sheetName' => '学生', // string
     *                 'NumberFormat' => [
     *                     'I' => 'yyyy-mm-dd', // string
     *                     'J' => 'yyyy-mm-dd', // string
     *                 ],
     *             ],
     *         ],
     *     ],
     * ]
     * 调用点: cycle-center/app/Controller/ToolExportPlanController.php:37（经 App\Integration\ExcelJsonRpcClient::exportManySheet）; org-center/app/Service/Implement/OrganizationServiceImpl.php:465（经 App\Integration\ExcelJsonRpcClient::exportManySheet）; user-center/app/Service/Implement/RoleFormServiceImpl.php:40（经 App\Integration\ExcelJsonRpcClient::exportManySheet）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'name' => null, // mixed
     *     'url' => null, // mixed
     * ];
     * 响应依据: 服务端实现: resource-center/app/JsonRpc/ExcelService.php
     */
    public function exportManySheet(array $userInfo,string $fileName,array $params): array;


    /**
     * 获取excel文件内容
     * @param string $fileName 文件名称
     * @param string $ossUrl oss临时文件地址
     * @param bool $deleteOssFile 是否删除oss文件，默认true
     * @param bool $isFastRead 是否快速读取，默认false
     * @return array
     */
    public function getContent(string $fileName,string $ossUrl, bool $deleteOssFile=true,bool $isFastRead=false): array;
}