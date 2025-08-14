<?php
/**
 * 本地聊天
 */
namespace app\common\model;

class TalkModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'talk';
    /**
     * 关联用户表
     * @param
     * @return \think\model\relation\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('UserModel', 'user_id', 'id');
    }
    /**
     * 关联发送用户表
     * @param
     * @return \think\model\relation\BelongsTo
     */
    public function senderUser()
    {
        return $this->belongsTo('UserModel', 'sender_user_id', 'id');
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'user_id' => $data['user_id'] ?? '0',
            'sender_user_id' => $data['sender_user_id'] ?? '0',
            'content' => $data['content'] ?? ''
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
        if (!empty($data['user_id'])) {
            $where[] = ['user_id', '=', $data['user_id']];
        }
        if (!empty($data['sender_user_id'])) {
            $where[] = ['sender_user_id', '=', $data['sender_user_id']];
        }
        if (!empty($data['user_id_all'])) {
            $where[] = ['user_id|sender_user_id', '=', $data['user_id_all']];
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
