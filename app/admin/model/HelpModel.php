<?php
/**
 * 帮助模型
 */
namespace app\admin\model;

use app\common\model\HelpModel as CommonHelpModel;
use app\common\enum\LanguageEnum;

class HelpModel extends CommonHelpModel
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
        $field = 'id, language, title, description, is_common, sort';
        $sort = 'sort_asc,id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        foreach ($list as &$info) {
            $info['language'] = LanguageEnum::getEnum($info['language']);
        }
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 帮助ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, language, title, description, content, is_common, sort';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
