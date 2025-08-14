<?php
/**
 * 角色模型
 */
namespace app\common\model;

class AdminRoleModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'admin_role';
    /**
     * 停止自动插入
     * @var bool
     */
    protected $createTime = false;
    /**
     * 获取动作
     * @param string $value 值
     * @return array
     */
    public function getAccessIdsAttr($value)
    {
        return explode(',', $value);
    }
    /**
     * 设置动作
     * @param string $value 值
     * @return string
     */
    public function setAccessIdsAttr($value)
    {
        return implode(',', $value);
    }
    /**
     * 获取所有类别
     * @param
     * @return array
     */
    public static function getAll()
    {
        $field = 'id, name';
        return self::list(0, 1, '', '', $field, [], 0);
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'name' => $data['name'] ?? '',
            'description' => $data['description'] ?? '',
            'access_ids' => $data['access'] ?? ''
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
        if (!empty($data['name'])) {
            $where[] = ['name', '=', $data['name']];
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
