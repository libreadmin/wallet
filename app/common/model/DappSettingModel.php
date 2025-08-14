<?php
/**
 * DAPP浏览器设置模型
 */
namespace app\common\model;

class DappSettingModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'dapp_setting';
    /**
     * 更新修改时间
     * @var bool
     */
    protected $updateTime = 'update_time';
    /**
     * 设置轮播图
     * @param array $value 值
     * @return string
     */
    public function setBannerAttr($value)
    {
        if ($value) {
            foreach ($value as &$val) {
                $val = (string)$val;
            }
            return json_encode($value);
        }
        return '';
    }
    /**
     * 获取轮播图
     * @param string $value 值
     * @return array
     */
    public function getBannerAttr($value)
    {
        if ($value) {
            return json_decode($value, true);
        }
        return [];
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'warning' => $data['warning'] ?? '',
            'banner' => $data['banner'] ?? []
        ];
        if (empty($data['id'])) {
            $save_data['language'] = $data['language'] ?? '';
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
            $where[] = ['id', '=', $data['id']];
        }
        if (!empty($data['language'])) {
            $where[] = ['language', '=', $data['language']];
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
