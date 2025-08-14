<?php
/**
 * 指南
 */
namespace app\web\model;

use app\common\model\GuideModel as CommonGuideModel;
use app\web\model\GuideCategoryModel;

class GuideModel extends CommonGuideModel
{
    /**
     * 获取全部
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getALl($type = 0, $language = '')
    {
        $data = [
            'type' => $type,
            'language' => $language
        ];
        $field = 'id, guide_category, title';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field)->toArray();
        $item = [];
        foreach ($list as $info) {
            $item[$info['guide_category']][] = [
                'id' => $info['id'],
                'title' => $info['title']
            ];
        }
        $new_list = [];
        $category_list = GuideCategoryModel::getALl($type, $language);
        foreach ($category_list as &$category_info) {
            $category_info['list'] = $item[$category_info['id']] ?? [];
            if ($category_info['list']) {
                $new_list[] = $category_info;
            }
        }
        return $new_list;
    }
    /**
     * 获取详情
     * @param int $id 指南ID
     * @return array
     */
    public static function getDetail($id = '')
    {
        $field = 'id, title, content, create_time';
        $guide_info = self::detail($id, $field);
        if ($guide_info) {
            $guide_info = $guide_info->toArray();
        }
        return $guide_info;
    }
}
