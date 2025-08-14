<?php
/**
 * 指南类别模型
 */
namespace app\admin\model;

use app\common\model\GuideCategoryModel as CommonGuideCategoryModel;
use app\common\enum\LanguageEnum;
use app\common\enum\GuideTypeEnum;

class GuideCategoryModel extends CommonGuideCategoryModel
{
    /**
     * 获取全部
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @return array
     */
    public static function getAll($type = 0)
    {
        $data = [
            'type' => $type
        ];
        $field = 'id, name_cn name';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, type, name_cn, name_en, name_kor, sort';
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
     * @param int $id 指南类别ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, type, name_cn, name_en, name_kor, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
