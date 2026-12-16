<?php

namespace linlic\JsonRpc;

interface PaperServiceInterface
{
    /**
     * 考试管理-试卷列表-功能字段列表的接口
     * @param array $params
     * @return array
     */
    public function getFields(array $params):array;

    /**
     * 考试管理-试卷列表-菜单设置的接口
     * @param array $params
     * @return array
     */
    public function getConfigs(array $params):array;

    /**
     * 考试管理-试卷列表-数据共享信息的接口
     * @param array $params
     * @return array
     */
    public function getShareFields(array $params):array;

    /*
    * 发布考试之后，同步试卷的引用信息【无返回值】
    * $paperIds：试卷ids
    * $examId：考试id
    */
    public function synPaperExamQuote($paperIds,$examId): void;

    /*
    * 根据试卷的id数组获取到试卷列表
    * $params里面的参数：paper_id_arr，表示试卷的id数组
    *
    * 实际请求参数示例（检索自实际 RPC 调用点）:
    * $params = [
    *     'paper_id_arr' => [], // array
    *     'source' => 'user_exam', // string
    * ];
    * 调用点: exam_center/app/Service/Implement/ExamCoreServiceImpl.php:205（经 App\Integration\PaperJsonRpcClient::getListByPaperId）; exam_center/app/Service/Implement/ExamCoreServiceImpl.php:207（经 App\Integration\PaperJsonRpcClient::getListByPaperId）; exam_center/app/Service/Implement/ReadPaperServiceImpl.php:112（经 App\Integration\PaperJsonRpcClient::getListByPaperId） 等共12处调用
    *
    * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
    * $result = [
    *     'status' => 0, // int
    *     'message' => 'paper_id_error', // string
    *     'data' => [], // array
    * ];
    * 响应依据: 服务端实现: paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php; paper-center/app/Service/Implement/PaperGroupServiceImpl.php
    */
    public function getListByPaperId($params): array;


    /*
    * 根据试卷的id数组获取到下面的题型设计和题目分数汇总的相关信息【PC端阅卷的时候 有使用】
    * $params里面的参数：paper_id_arr，表示试卷的id数组
    *
    * 实际请求参数示例（检索自实际 RPC 调用点）:
    * $params = [
    *     'paper_id_arr' => 'string', // string
    * ];
    * 调用点: exam_center/app/Service/Implement/ExamCoreServiceImpl.php:266（经 App\Integration\PaperJsonRpcClient::getQsTypeByPaperId）
    *
    * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
    * $result = [
    *     '<dynamic_key>' => null, // mixed（动态键）
    * ];
    * 响应依据: 服务端实现: paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php；调用方读取字段: exam_center/app/Service/Implement/ExamCoreServiceImpl.php::getUserExamDetail
    */
    public function getQsTypeByPaperId($params): array;


    /*
    * 根据试卷的id数组获取到下面的题型设计和题目的相关信息
    * $params里面的参数：
    * show_answer：  是否显示答案 1显示2不显示
    * configShow：   1表示config不显示成 key=>val的形式  2表示需要进行处理 显示成key=>val的形式
    * paper_id_arr： 试卷列表的id，数组格式
    * is_option_shuffle： 是否选项乱序 1表示是     2表示否
    * is_question_shuffle：  是否题目乱序 1表示是   2表示否
    * $qsTypeArr:  数组格式， 表示需要展示的题型值。不传则默认为空数组，表示返回全部题型下的题目信息
    * deal_paper： 是否对试卷列表进行处理，加上额外信息。1表示是，0表示否，默认为0【额外信息主要是加上试卷的分类名称、状态名称、发布人】
    */
    public function getPaperQsList($params): array;


    /*
    * 获取到题型设计和题目的相关信息的公共方法【此方法像是上面getQsTypeByPaperId和getPaperQsList方法合并在一起的返回体】
    * 根据试卷的id数组和题型设计，获取到题型设计和题目的相关信息
    * $params['limit']：题目列表每页的数据量。如果为0，则不需要分页，读取全部的题目数据。如果不为0，则对题目数据进行分页。
    * $params['page']：limit不为0的时候，进行分页时，当前的页数。
    * $params['paper_id_arr']：需要展示的试卷的Id数组
    * $params['qs_type_arr']：需要展示的题型的数组。如果为空，则会读取试卷下的所有题型
    * $params['show_qs']：是否需要展示题目信息，默认为0，1表示展示题目信息，0表示不展示题目信息。如果为0，则返回的qs_info为空数组。
    * $params['configShow']：1表示config和答案  不显示成 key=>val的形式  2表示都显示成key=>val的形式
    */
    public function getQsInfoByPaperId($params): array;

    /*
     * 根据模块业务编号、题目集合生成组卷题目信息
     * $params['module_business_id'] 模块的业务编号
     * $params['module_name'] 模块名称
     * $params['title_name'] 主题名称|组卷名称（非必填项）
     * $params['qids_data'] 题库题目编号对应分值集合[['qid'=>'123456','ques_score'=>'2.0'],
     * ['qid'=>'456789','ques_score'=>'0']]无分值时value为0
     * $params['pass_score'] 组卷的合格分一位小数，不存在合格分时可不传
     * $params['org_id'] 机构编号
     * $params['system_id'] 系统编号
     * $params['menu_id'] 菜单编号
     * @return ['code'=>0,'paper_id'=>$paper_id]
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'module_business_id' => 0, // int
     *     'module_name' => 'string', // string
     *     'title_name' => 'string', // string
     *     'qids_data' => 'string', // string
     *     'org_id' => 'string', // string
     *     'system_id' => 'string', // string
     *     'menu_id' => 'string', // string
     * ];
     * 调用点: mooc-center/app/Service/Implement/CourseServiceImpl.php:514（经 App\Integration\PaperJsonRpcClient::addModulePaperQuestion）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 1, // int
     *     'msg' => 'params_error', // string
     *     'paper_id' => null, // mixed
     * ];
     * 响应依据: 服务端实现: paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php
     * */
    public function addModulePaperQuestion($params):array;

    //通过缓存获取getPaperQsList 数据
    /**
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'paper_id_arr' => [], // array
     *     'configShow' => 2, // int
     *     'show_answer' => 2, // int
     *     'is_option_shuffle' => true, // bool
     *     'is_question_shuffle' => true, // bool
     *     'qs_type_arr' => [], // array
     * ];
     * 调用点: exam_center/app/Service/Implement/ExamCoreServiceImpl.php:777（经 App\Integration\PaperJsonRpcClient::getPaperQsList）; exam_center/app/Service/Implement/ExamCoreServiceImpl.php:785（经 App\Integration\PaperJsonRpcClient::getPaperQsList）; exam_center/app/Service/Implement/ExamCoreServiceImpl.php:988（经 App\Integration\PaperJsonRpcClient::getPaperQsList） 等共9处调用
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php; paper-center/app/Service/Implement/PaperGroupServiceImpl.php）
     */
    public function getPaperQsListCache($params):string;
    //通过缓存获取getQsInfoByPaperId数据
    /**
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'paper_id_arr' => 'string', // string
     *     'show_qs' => 1, // int
     *     'configShow' => 2, // int
     * ];
     * 调用点: exam_center/app/Service/Implement/ReadPaperServiceImpl.php:152（经 App\Integration\PaperJsonRpcClient::getQsInfoByPaperId）; exam_center/app/Service/Implement/ReadPaperServiceImpl.php:207（经 App\Integration\PaperJsonRpcClient::getQsInfoByPaperId）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = 'string'; // string
     * 响应依据: 实现方法返回类型声明（paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php; paper-center/app/Service/Implement/PaperGroupServiceImpl.php）
     */
    public function getQsInfoByPaperIdCache($params):string;
    /**
     * 获取题目信息（脱离未脱离题库）
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'qids' => [], // array
     *     'type' => 2, // int
     *     'configShow' => 1, // int
     *     'showAnswer' => 2, // int
     * ];
     * 调用点: exam_center/app/Service/Implement/ReadPaperServiceImpl.php:182（经 App\Integration\PaperJsonRpcClient::getDealQuestionData）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     'code' => 0, // int
     *     'msg' => 'data_error', // string
     *     'data' => [], // array
     * ];
     * 响应依据: 服务端实现: paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperGroupServiceImpl.php
     */
    public function getDealQuestionData($params): array;

    /**
     * 获取试卷和题目信息
     * @param array $paper_id_arr
     * @param array $ques_id_arr
     * @return array
     */
    public function getPapersQuestions(array $paper_id_arr,array $ques_id_arr=[]):array;

    /**
     * 根据条件获取试卷id数组
     * @param $params $params['where'] 查询条件
     * @return array
     */
    public function getPaperIdsByWhere($params):array;

    /**
     * 获取题目信息带考试信息
     * @param array $params $params['select'] 查询字段 $params['where'] 查询条件 $params
     * $params['paperSelect'] 查询字段 $params['paperWhere']
     * @return array
     *
     * 实际请求参数示例（检索自实际 RPC 调用点）:
     * $params = [
     *     'select' => ['paper_id', 'ques_id', 'ques_type', 'ques_score'], // array<string>
     *     'where' => [
     *         [
     *             'org_id', // string
     *             '=', // string
     *             null, // mixed
     *         ], // array<string>（含 mixed 元素）
     *     ],
     *     'paperSelect' => ['paper_id', 'paper_name'], // array<string>
     *     'paperWhere' => [
     *         [
     *             'org_id', // string
     *             '=', // string
     *             null, // mixed
     *         ], // array<string>（含 mixed 元素）
     *     ],
     *     'paperWhereRaw' => 'string', // string
     *     'orderByRaw' => 'string', // string
     * ];
     * 调用点: exam_center/app/Service/Implement/ExamServiceImpl.php:4099（经 App\Integration\PaperJsonRpcClient::getQuestionsWithPapers）; exam_center/app/Service/Implement/ExamServiceImpl.php:4467（经 App\Integration\PaperJsonRpcClient::getQuestionsWithPapers）
     *
     * 实际返回数据示例（检索自服务端实现/调用方读取字段）:
     * $result = [
     *     [
     *         'paper' => [
     *             'final_total_score' => null, // mixed
     *         ],
     *         'paper_id' => null, // mixed
     *     ],
     * ];
     * 响应依据: 调用方读取字段（exam_center/app/Service/Implement/ExamServiceImpl.php::exportScoreRateList）；服务端实现: paper-center/app/JsonRpc/PaperService.php; paper-center/app/Service/Implement/PaperServiceImpl.php
     */
    public function getQuestionsWithPapers(array $params):array;

    /**
     * 根据菜单id获取对应的试卷列表
     * @param $select
     * @param $org_id
     * @param $menu_id
     * @param string $system_id
     * @return array
     */
    public function getPaperList($select,$org_id,$menu_id,$system_id=''):array;


    /**
     * 试卷流程回调
     * @param array $params
     * @return bool
     */
    public function flowCallback(array $params):bool;

    /**
     * 试卷流程字段
     * @param array $params
     * @return array
     */
    public function flowFields(array $params):array;
}