<?php
/**
 * 管理员模型
 */
namespace app\common\model;

class AdminModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'admin';
    /**
     * 关联角色表
     * @param
     * @return \think\model\relation\belongsTo
     */
    public function role()
    {
        return $this->belongsTo('AdminRoleModel', 'role_id', 'id');
    }
    /**
     * 获取状态
     * @param string $value 值
     * @return array
     */
    public function getStatusAttr($value)
    {
        $row = ['0' => '停用', '1' => '启用'];
        return [
            'name' => $row[$value],
            'value' => $value
        ];
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'username' => $data['username'] ?? '',
            'name' => $data['name'] ?? '',
            'role_id' => $data['role_id'] ?? ''
        ];
        if (empty($data['id'])) {
            $save_data['status'] = 1;
            $save_data['password'] = $data['password'];
        } else {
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
            if (is_array($data['id'])) {
                $where[] = ['id', 'IN', $data['id']];
            } else {
                $where[] = ['id', '=', $data['id']];
            }
        }
        if (!empty($data['status']) || (isset($data['status']) && $data['status'] == '0')) {
            $where[] = ['status', '=', $data['status']];
        }
        if (!empty($data['role_id'])) {
            $where[] = ['role_id', '=', $data['role_id']];
        }
        if (!empty($data['username'])) {
            $where[] = ['username', '=', $data['username']];
        }
        if (!empty($data['name'])) {
            $where[] = ['name', 'LIKE', '%'.$data['name'].'%'];
        }
        if (!empty($data['is_super']) || (isset($data['is_super']) && $data['is_super'] == '0')) {
            $where[] = ['is_super', '=', $data['is_super']];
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
