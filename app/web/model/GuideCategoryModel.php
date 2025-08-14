<?php
/**
 * 指南类别
 */
namespace app\web\model;

use app\common\model\GuideCategoryModel as CommonGuideCategoryModel;

class GuideCategoryModel extends CommonGuideCategoryModel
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
            'type' => $type
        ];
        $field = 'id, name_cn, name_en, name_kor';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field)->toArray();
        if ($language == '1') {
            $item = array_column($list, 'name_cn', 'id');
        } elseif ($language == '2') {
            $item = array_column($list, 'name_en', 'id');
        } elseif ($language == '3') {
            $item = array_column($list, 'name_kor', 'id');
        } else {
            $item = [];
        }
        $new_list = [];
        foreach ($item as $key => $value) {
            $new_list[] = [
                'id' => $key,
                'name' => $value
            ];
        }
        return $new_list;
    }
    /**
     * 根据ID获取名称
     * @param int $id 数据
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getNameById($id = 0, $language = '')
    {
        if ($language == '1') {
            $guide_category_info = self::detail($id, 'name_cn');
        } elseif ($language == '2') {
            $guide_category_info = self::detail($id, 'name_en');
        } elseif ($language == '3') {
            $guide_category_info = self::detail($id, 'name_kor');
        }
        return $guide_category_info['name'] ?? '';
    }
}
