<?php
/**
 * 版本号模型
 */
namespace app\common\model;

use think\facade\Cache;
use think\facade\Config;

class VersionModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'version';
    /**
     * 获取最新的版本号
     * @param int $type 类型，1安卓，2iOS
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getVersion($type = '', $language = '')
    {
        Cache::delete('version:type:' . $type . ':language:' . $language);
        $version_info = Cache::get('version:type' . $type . ':language:' . $language);
        if (!$version_info) {
            $field = 'is_force, url, version_name, version_code, title_' . $language . ', content_' . $language;
            $version_info = self::detail(['type' => $type], $field, '', 'id_desc');
            if ($version_info) {
                $version_info = $version_info->toArray();
                $version_info['title'] = $version_info['title_' . $language];
                $version_info['content'] = $version_info['content_' . $language];
                unset($version_info['title_' . $language]);
                unset($version_info['content_' . $language]);
            }
            Cache::set('version:type:' . $type . ':language:' . $language, $version_info);
        }
        return $version_info;
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'type' => $data['type'] ?? 0,
            'is_force' => $data['is_force'] ?? 0,
            'title_cn' => $data['title_cn'] ?? '',
            'title_en' => $data['title_en'] ?? '',
            'title_kor' => $data['title_kor'] ?? '',
            'title_jp' => $data['title_jp'] ?? '',
            'title_cht' => $data['title_cht'] ?? '',
            'content_cn' => $data['content_cn'] ?? '',
            'content_en' => $data['content_en'] ?? '',
            'content_kor' => $data['content_kor'] ?? '',
            'content_jp' => $data['content_jp'] ?? '',
            'content_cht' => $data['content_cht'] ?? '',
            'url' => $data['url'] ?? '',
            'version_name' => $data['version_name'] ?? '',
            'version_code' => $data['version_code'] ?? ''
        ];
        if (!empty($data['id'])) {
            $save_data['id'] = $data['id'];
        }
        return $save_data;
    }
    /**
     * 获取where
     * @param array $data 数据
     * @return array
     */
    protected static function setWhere($data = [])
    {
        $where = [];
        if (!empty($data['id'])) {
            $where[] = ['id', '=', $data['id']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        if (!empty($data['version_name'])) {
            $where[] = ['version_name', '=', $data['version_name']];
        }
        if (!empty($data['version_code'])) {
            $where[] = ['version_code', '=', $data['version_code']];
        }
        if (!empty($data['type'])) {
            $where[] = ['type', '=', $data['type']];
        }
        if (!empty($data['is_force']) || (isset($data['is_force']) && $data['is_force'] == '0')) {
            $where[] = ['is_force', '=', $data['is_force']];
        }
        if (!empty($data['content'])) {
            $where[] = ['content_cn|content_en|content_kor|content_jp|content_cht', 'LIKE', '%' . $data['content'] . '%'];
        }
        return $where;
    }
    /**
     * 获取order
     * @param string $sort 排序条件
     * @return array
     */
    protected static function setOrder($sort = '')
    {
        $sort = explode(',', $sort);
        $order = [];
        if (!empty($sort) && is_array($sort)) {
            foreach ($sort as $value) {
                switch ($value) {
                    case 'id_desc':
                        $order['id'] = 'desc';
                        break;
                    case 'id_asc':
                        $order['id'] = 'asc';
                        break;
                }
            }
        }
        if (empty($order)) {
            $order['id'] = 'desc';
        }
        return $order;
    }
}
