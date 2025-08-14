<?php
/**
 * 版本更新模型
 */
namespace app\admin\model;

use app\common\model\VersionModel as CommonVersionModel;
use think\facade\Cache;

class VersionModel extends CommonVersionModel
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
        $field = 'id, type, is_force, version_name, version_code, url, create_time';
        $sort = '';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取详情
     * @param int $id 版本ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $field = 'id, type, is_force, title_cn, title_en, title_kor, title_jp, title_cht, content_cn, content_en, content_kor, content_jp, content_cht, version_name, version_code, url, create_time';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取编辑用详情
     * @param int $id 版本ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, type, is_force, title_cn, title_en, title_kor, title_jp, title_cht, content_cn, content_en, content_kor, content_jp, content_cht, version_name, version_code, url';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 创建
     * @param array $data 数据
     * @return \app\common\model\BaseModel
     */
    public static function add($data = [])
    {
        $type = $data['type'] ?? 0;
        Cache::delete('version:type:' . $type . ':language:cn');
        Cache::delete('version:type:' . $type . ':language:en');
        Cache::delete('version:type:' . $type . ':language:kor');
        Cache::delete('version:type:' . $type . ':language:jp');
        Cache::delete('version:type:' . $type . ':language:cht');
        return parent::add($data);
    }
    /**
     * 编辑
     * @param array $data 数据
     * @return \app\common\model\BaseModel
     */
    public static function edit($data = [])
    {
        $type = $data['type'] ?? 0;
        Cache::delete('version:type:' . $type . ':language:cn');
        Cache::delete('version:type:' . $type . ':language:en');
        Cache::delete('version:type:' . $type . ':language:kor');
        Cache::delete('version:type:' . $type . ':language:jp');
        Cache::delete('version:type:' . $type . ':language:cht');
        return parent::edit($data);
    }
    /**
     * 删除
     * @param int $id 版本ID
     * @param int $type 类型，1安卓，2iOS
     * @return bool
     */
    public static function delByIdAndType($id = 0, $type = 0)
    {
        Cache::delete('version:type:' . $type . ':language:cn');
        Cache::delete('version:type:' . $type . ':language:en');
        Cache::delete('version:type:' . $type . ':language:kor');
        Cache::delete('version:type:' . $type . ':language:jp');
        Cache::delete('version:type:' . $type . ':language:cht');
        $data = compact('id', 'type');
        return self::del($data);
    }
}
