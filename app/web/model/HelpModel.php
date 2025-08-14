<?php
/**
 * 帮助
 */
namespace app\web\model;

use app\common\model\HelpModel as CommonHelpModel;

class HelpModel extends CommonHelpModel
{
    /**
     * 获取全部标题
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getAllTitle($language = '')
    {
        $data = [
            'language' => $language,
            'is_common' => 0
        ];
        $field = 'id, title';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取常用全部标题
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getAllCommonTitle($language = '')
    {
        $data = [
            'language' => $language,
            'is_common' => 1
        ];
        $field = 'id, title';
        $sort = 'sort_asc,id_desc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取详情
     * @param int $id 帮助ID
     * @return array
     */
    public static function getDetail($id = '')
    {
        $field = 'id, language, is_common, title, description, content';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取第一条详情
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getFirstDetail($language = '')
    {
        $field = 'id, language, is_common, title, description, content';
        $info = self::detail(['language' => $language], $field, '', 'sort asc,id desc');
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取上一条和下一条
     * @param int $is_common 是否常用，0否，1是
     * @param int $id 帮助ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getNextAndPrev($is_common = 0, $id = '', $language = '')
    {
        $this_key = '';
        if ($is_common) {
            $all = self::getAllCommonTitle($language);
        } else {
            $all = self::getAllTitle($language);
        }
        foreach ($all as $key => $info) {
            if ($info['id'] == $id) {
                $this_key = $key;
                break;
            }
        }
        if (!$this_key && $this_key !== 0) {
            return [
                'prev' => null,
                'next' => null
            ];
        }
        $prev_key = $this_key - 1;
        $prev_info = null;
        if (isset($all[$prev_key])) {
            $prev_info = $all[$prev_key];
        }
        $next_key = $this_key + 1;
        $next_info = null;
        if (isset($all[$next_key])) {
            $next_info = $all[$next_key];
        }
        return [
            'prev' => $prev_info,
            'next' => $next_info
        ];
    }
}
