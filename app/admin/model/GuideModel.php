<?php
/**
 * 指南模型
 */
namespace app\admin\model;

use app\common\model\GuideModel as CommonGuideModel;
use app\common\enum\LanguageEnum;
use app\common\enum\GuideTypeEnum;

class GuideModel extends CommonGuideModel
{
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, language, type, guide_category, title, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        foreach ($list as &$info) {
            $info['language'] = LanguageEnum::getEnum($info['language']);
            $info['type'] = GuideTypeEnum::getEnum($info['type']);
        }
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 指南ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, language, type, guide_category, title, content, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
