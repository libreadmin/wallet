<?php
/**
 * 帮助模型
 */
namespace app\common\model;

class HelpModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'help';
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
            'language' => $data['language'] ?? '',
            'title' => $data['title'] ?? '',
            'description' => $data['description'] ?? '',
            'content' => $data['content'] ?? '',
            'is_common' => $data['is_common'] ?? '0',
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
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        if (!empty($data['language'])) {
            $where[] = ['language', '=', $data['language']];
        }
        if (!empty($data['title'])) {
            $where[] = ['title', 'LIKE', '%' . $data['title'] . '%'];
        }
        if (!empty($data['is_common']) || (isset($data['is_common']) && $data['is_common'] == '0')) {
            $where[] = ['is_common', '=', $data['is_common']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['title|description', 'LIKE', '%' . $data['keywords'] . '%'];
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
