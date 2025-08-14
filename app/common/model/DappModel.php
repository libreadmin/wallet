<?php
/**
 * DAPP浏览器模型
 */
namespace app\common\model;

class DappModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'dapp';
    /**
     * 更新修改时间
     * @var bool
     */
    protected $updateTime = 'update_time';
    /**
     * 设置类型
     * @param array $value 值
     * @return string
     */
    public function setTypeAttr($value)
    {
        foreach ($value as &$val) {
            $val = (string)$val;
        }
        return json_encode($value);
    }
    /**
     * 设置链ID
     * @param array $value 值
     * @return string
     */
    public function setChainidAttr($value)
    {
        foreach ($value as &$val) {
            $val = (string)$val;
        }
        return json_encode($value);
    }
    /**
     * 获取类型
     * @param string $value 值
     * @return string
     */
    public function getTypeAttr($value)
    {
        return json_decode($value, true);
    }
    /**
     * 获取链ID
     * @param string $value 值
     * @return string
     */
    public function getChainidAttr($value)
    {
        return json_decode($value, true);
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'type' => $data['type'] ?? [],
            'chainid' => $data['chainid'] ?? [],
            'image' => $data['image'] ?? '',
            'name_cn' => $data['name_cn'] ?? '',
            'name_en' => $data['name_en'] ?? '',
            'name_kor' => $data['name_kor'] ?? '',
            'name_jp' => $data['name_jp'] ?? '',
            'name_cht' => $data['name_cht'] ?? '',
            'description_cn' => $data['description_cn'] ?? '',
            'description_en' => $data['description_en'] ?? '',
            'description_kor' => $data['description_kor'] ?? '',
            'description_jp' => $data['description_jp'] ?? '',
            'description_cht' => $data['description_cht'] ?? '',
            'url' => $data['url'] ?? '',
            'twitter' => $data['twitter'] ?? '',
            'telegram' => $data['telegram'] ?? '',
            'discord' => $data['discord'] ?? '',
            'is_recommend' => $data['is_recommend'] ?? 0,
            'sort' => $data['sort'] ?? 0,
            'admin_id' => $data['admin_id'] ?? 0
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
        if (!empty($data['type'])) {
            $where[] = ['type', 'LIKE', '%"' . $data['type'] . '"%'];
        }
        if (!empty($data['chainid'])) {
            $where[] = ['chainid', 'LIKE', '%"' . $data['chainid'] . '"%'];
        }
        if (!empty($data['is_recommend']) || (isset($data['is_recommend']) && $data['is_recommend'] == '0')) {
            $where[] = ['is_recommend', '=', $data['is_recommend']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        if (!empty($data['name'])) {
            $where[] = ['name_cn|name_en|name_kor|name_jp|name_cht', '=', $data['keywords']];
        }
        if (!empty($data['url'])) {
            $where[] = ['url', '=', $data['url']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['name_cn|name_en|name_kor|name_jp|name_cht|url', 'LIKE', '%' . $data['keywords'] . '%'];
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
