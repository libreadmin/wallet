<?php
/**
 * DAPP浏览器类型模型
 */
namespace app\common\model;

class DappTypeModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'dapp_type';
    /**
     * 更新修改时间
     * @var bool
     */
    protected $updateTime = 'update_time';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'name' => $data['name'] ?? '',
            'is_recommend' => $data['is_recommend'] ?? 0,
            'sort' => $data['sort'] ?? 0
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
        if (!empty($data['name'])) {
            $where[] = ['name', '=', $data['name']];
        }
        if (!empty($data['is_recommend']) || (isset($data['is_recommend']) && $data['is_recommend'] == '0')) {
            $where[] = ['is_recommend', '=', $data['is_recommend']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name', 'LIKE', '%' . $data['keywords'] . '%'];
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
                    case 'sort_desc':
                        $order['sort'] = 'desc';
                        break;
                    case 'sort_asc':
                        $order['sort'] = 'asc';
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
