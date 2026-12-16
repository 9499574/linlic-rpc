<?php

namespace linlic\JsonRpc;

interface QuestionServiceInterface
{

    /**
     * 题库-模块字段
     * @param $params ['org_id'=>-1]
     * @return array
     */
    public function questionField($params):array;
    /**
     * 题库-创建机构题库表（按机构和类型分表）
     * @param $params ['org_id'=>'123']
     * @return array
     */
    public function createOrganQuestionTable($params):array;

    /**
     * 题库-菜单设置
     * @param $params ['org_id'=>-1]
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'org_id' => -1, // int
     * ];
     * 调用点: field-conf-center/app/Service/Implement/QuestionConfServiceImpl.php:30（经 App\Integration\QuestionRpcClient::questionConf）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'is_open_question' => [], // array
     *     'use_ai_set' => [], // array
     *     'info_search_field' => [], // array
     * ];
     * 响应依据: 服务端实现: question-center/app/JsonRpc/QuestionService.php; question-center/app/JsonRpc/QuestionAbstractService.php
     */
    public function questionConf(array $params):array;

    /**
     * 题库-根据指定条件获取应用分类集合
     * @columnArr
     * @param $where
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * // 按接口形参名组装
     * [
     *     'columnArr' => ['sc_id', 'cate_type', 'created_by'], // array<string>
     *     'where' => [
     *         'sc_ids' => [], // array
     *     ],
     * ]
     * 调用点: paper-center/app/Service/Implement/PaperTemplateServiceImpl.php:392（经 App\Integration\QuestionJsonRpcClient::getShowCateData）; paper-center/app/Service/Implement/PaperGroupServiceImpl.php:212（经 App\Integration\QuestionJsonRpcClient::getShowCateData）; paper-center/app/Service/Implement/PaperGroupServiceImpl.php:1271（经 App\Integration\QuestionJsonRpcClient::getShowCateData） 等共6处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'cate_type' => null, // mixed
     *         'sc_id' => null, // mixed
     *         'created_by' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（paper-center/app/Service/Implement/PaperTemplateServiceImpl.php::setGroupShowCateQuestion; paper-center/app/Service/Implement/PaperGroupServiceImpl.php::setQsType）；服务端实现: question-center/app/JsonRpc/QuestionService.php
     */
    public function getShowCateData(array $columnArr,$where):array;

    /**
     * 根据指定分类ID获取分类名称和上级名称
     * @param string $scId
     * @return string
     */
    public function getShowCateLevelName(string $scId):string;

    /**
     * 题库-根据指定分类、获取题目的题型集合
     * @param $params ['sc_ids']
     * @return array
     */
    public function getShowQuesType(array $params):array;

    /**
     * 题库-根据指定分类、获取题型对应的题目总数量
     * @param $params ['sc_ids'=>'681861910698086400','ques_types'=>[1,2,3]  ques_types不传时返回全部题型数量
     * @return array
     */
    public function getShowQuesTypeQidNum(array $params):array;

    /*
      * 按照分类返回各题型的题目集合
      * $params sc_ids  指定应用分类
      * $params ques_types 题目类型。array
      * $params is_special是否过滤暗示性题。1表示是  0表示否  ---目前未做限制
      * $params draw_num 抽题数量
      * 根据指定分类、指定题型获取题目ID集合
      *  return  [1=>['123','456','789'],2=>['123','456','789'],3=>['123','456','789']] 1,2,3 代表题型，每种题型都会返回指定抽题数量的题目集合 （共用题组的题目会放在相邻的位置）
      *
      * 实际请求参数示例（检索自实际 RPC 调用点）:
      * $params = [
      *     'sc_ids' => null, // mixed
      *     'ques_types' => [], // array
      *     'draw_num' => 100, // int
      * ];
      * 调用点: paper-center/app/Service/Implement/PaperTemplateServiceImpl.php:457（经 App\Integration\QuestionJsonRpcClient::getShowQuesTypeQids）; paper-center/app/Service/Implement/PaperGroupServiceImpl.php:597（经 App\Integration\QuestionJsonRpcClient::getShowQuesTypeQids）; practice-center/app/Service/Implement/ShowCateServiceImpl.php:72（经 App\Integration\QuestionRpcClient::getShowQuesTypeQids）
      *
      * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
      * $result = [
      *     '<dynamic_key>' => null, // mixed（动态键）
      * ];
      * 响应依据: 服务端实现: question-center/app/JsonRpc/QuestionService.php; question-center/app/Service/Implement/OrganQuestionServiceImpl.php；调用方读取字段: paper-center/app/Service/Implement/PaperTemplateServiceImpl.php::setGroupShowCateQuestion; paper-center/app/Service/Implement/PaperGroupServiceImpl.php::synGroupQuesType
     * */
    public function getShowQuesTypeQids(array $params):array;

    /* 按照指定分类、指定题型返回所有困难度下的题目编号集合
     * $params sc_ids  指定应用分类
     * $params ques_type 题目类型。string
     * $params is_special是否过滤暗示性题。1表示是  0表示否  ---目前未做限制
     * $params complexity array 困难度类型(优先按传来的困难度给，没有的话，就按设置的3个困难度 依次抽取)
     * $params draw_num 抽题数量
     * 根据指定分类、指定题型获取题目ID集合
     *  return  [1=>['123','456','789'],2=>['123','456','789'],3=>['123','456','789']] 1,2,3 代表困难度，每种困哪度都会返回指定抽题数量的题目集合 （共用题组的题目会放在相邻的位置）
     * */
    public function getShowQuesTypeComplexityQids(array $params):array;
    /*
     * 根据条件获取题库的数据
     * type:1表示未脱离(即未选) **仅存在type为1的情况
     * qids 题目集合。type为1的时候 就是原始题库的qid,type为2的时候 就是paper_questions表里的ques_id。
     * showAnswer  是否显示答案 1显示2不显示
     * configShow：1表示config不显示成 key=>val的形式  2表示需要进行处理 显示成key=>val的形式
     * is_option_shuffle 是否选项乱序 1 是 2 否
     * is_question_shuffle 是否题目乱序 1 是2 否
     * search_key  未选题目增加关键词搜索
     * 最终返回的数据格式为：['qid1'=>[],'qid2'=>[]]
     */
    public function getDealQuestionData($params):array;
    /**
     * 根据题目编号获取题目信息
     * $params qid
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $qid = ''; // string
     * 调用点: paper-center/app/Service/Implement/PaperQuestionServiceImpl.php:411（经 App\Integration\QuestionJsonRpcClient::getQuestionInfo）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'ques_type' => null, // mixed
     * ];
     * 响应依据: 服务端实现: question-center/app/JsonRpc/QuestionService.php; question-center/app/Service/Implement/OrganQuestionServiceImpl.php；调用方读取字段: paper-center/app/Service/Implement/PaperQuestionServiceImpl.php::actUnQues
     */
    public function getQuestionInfo($qid):array;

    /*
    * 根据关键词获取一批题目编号
     * $keyword -搜索关键词
    */
    public function getEsSearchKeyQids($keyword):array;

    /*
     * 获取一批题目全部基本信息
    */
    public function getQuestionData($qids):array;

    /**
     * 批量导入题目
     * @param string $redisKey
     * @return string
     */
    public function batchImportQuestion(string $redisKey):string;

    /*
      * 指定分类指定题型指定抽题数量抽题(非分组抽题）
      * $params sc_ids  指定应用分类
      * $params ques_types 题目类型。array
      * $params draw_num 抽题数量
      * 根据指定分类、指定题型获取题目ID集合
      *  return  [1=>['123','456','789'],2=>['123','456','789'],3=>['123','456','789']] 1,2,3 代表题型，每种题型都会返回指定抽题数量的题目集合 （共用题组的题目会放在相邻的位置）
      *
      * 实际请求参数示例（检索自实际 RPC 调用点）:
      * $params = [
      *     'sc_ids' => ['-1'], // array<string>
      *     'ques_types' => [], // array
      *     'draw_num' => 0, // int
      * ];
      * 调用点: paper-center/app/Service/Implement/PaperQuestionServiceImpl.php:728（经 App\Integration\QuestionJsonRpcClient::getWhereQuesTypeQids）
      *
      * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
      * $result = [
      *     'code' => 0, // int
      *     'msg' => 'data_error', // string
      *     '<dynamic_key>' => null, // mixed（动态键）
      * ];
      * 响应依据: 服务端实现: question-center/app/JsonRpc/QuestionService.php; question-center/app/Service/Implement/OrganQuestionServiceImpl.php；调用方读取字段: paper-center/app/Service/Implement/PaperQuestionServiceImpl.php::updateNotSelectQuestion
     * */
    public function getWhereQuesTypeQids(array $params):array;


    /**
     * 获取一批分类名称和上级名称集合
     * @param array $scIds
     * @return array
     */
    public function getShowCateLevelNameData(array $scIds):array;

    /**
     * 根据分类id获取分类名称
     * @param array $scIds
     * @return array
     */
    public function getShowCateName(array $scIds): array;

    /**
     * 获取题库上传记录是否结束状态
     * @param array $uploadIds
     * @return array
     */
    public function getQuestionUploadRecordIsEndStatus(array $uploadIds):array;


}