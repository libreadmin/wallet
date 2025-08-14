<?php
/**
 * 邀请奖励模型
 */
namespace app\common\model;

class InviteBonusModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'invite_bonus';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'amount' => $data['amount'] ?? 0,
            'type' => $data['type'] ?? 0
        ];
        if (empty($data['id'])) {
            $save_data['user_id'] = $data['user_id'] ?? 0;
            $save_data['buff_id'] = $data['buff_id'] ?? 0;
            $save_data['task_id'] = $data['task_id'] ?? 0;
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
        if (!empty($data['user_id'])) {
            $where[] = ['user_id', '=', $data['user_id']];
        }
        if (!empty($data['buff_id'])) {
            $where[] = ['buff_id', '=', $data['buff_id']];
        }
        if (!empty($data['task_id'])) {
            $where[] = ['task_id', '=', $data['task_id']];
        }
        if (!empty($data['type'])) {
            $where[] = ['type', '=', $data['type']];
        }
        if (!empty($data['create_time_start'])) {
            $where[] = ['create_time', '>=', $data['create_time_start']];
        }
        if (!empty($data['create_time_end'])) {
            $where[] = ['create_time', '<=', $data['create_time_end']];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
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
