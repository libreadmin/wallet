<?php
/**
 * 动作模型
 */
namespace app\admin\model;

use app\common\model\AdminAccessModel as CommonAdminAccessModel;
use think\facade\Cache;

class AdminAccessModel extends CommonAdminAccessModel
{
    /**
     * 根据动作获取详情
     * @param string $id ID
     * @return array
     */
    public static function getInfoById($id)
    {
        return $id > 0 ? self::getAll()[$id] : [];
    }
    /**
     * 根据ID获取动作
     * @param array $ids ID
     * @return array
     */
    public static function getByIds($ids = 0)
    {
        $data = self::getAll();
        $access = [];
        foreach ($data as $info) {
            if (in_array($info['id'], $ids)) {
                $access[] = $info;
            }
        }
        return $access;
    }
    /**
     * 根据上级ID获取下级动作
     * @param int $parent_id 上级ID
     * @return array
     */
    public static function getByPid($parent_id = 0)
    {
        $data = self::getAll();
        $access = [];
        foreach ($data as $info) {
            if (strval($info['parent_id']) == $parent_id) {
                $access[] = $info;
            }
        }
        return $access;
    }
    /**
     * 获取所有动作(树状结构)
     * @param
     * @return array
     */
    public static function getTree()
    {
        return self::getCache()['tree'] ?? [];
    }
    /**
     * 获取所有动作
     * @param
     * @return array
     */
    public static function getAll()
    {
        return self::getCache()['all'] ?? [];
    }
    /**
     * 获取动作缓存
     * @param
     * @return array
     */
    public static function getCache()
    {
        Cache::delete('role_access');
        if (!$data = Cache::get('role_access')) {
            $access = static::order(['sort' => 'asc', 'id' => 'asc'])->column('id, name, parent_id, router_name, button_name, url', 'id');
            $all = $access;
            $tree = [];
            foreach ($access as $fk => $first) {
                if ($first['parent_id'] == 0) {
                    $first['child'] = [];
                    unset($access[$fk]);
                    foreach ($access as $sk => $second) {
                        if ($second['parent_id'] > 0 && $second['parent_id'] == $first['id']) {
                            $second['child'] = [];
                            unset($access[$sk]);
                            foreach ($access as $tk => $third) {
                                if ($third['parent_id'] > 0 && $third['parent_id'] == $second['id']) {
                                    $third['child'] = [];
                                    unset($access[$tk]);
                                    foreach ($access as $fok => $fourth) {
                                        if ($fourth['parent_id'] > 0 && $fourth['parent_id'] == $third['id']) {
                                            unset($access[$fok]);
                                            $third['child'][] = $fourth;
                                        }
                                    }
                                    $second['child'][] = $third;
                                }
                            }
                            $first['child'][] = $second;
                        }
                    }
                    $tree[] = $first;
                }
            }
            Cache::tag('cache')->set('role_access', compact('all', 'tree'));
        }
        return Cache::get('role_access');
    }
}
