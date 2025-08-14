<?php
/**
 * 邀请人员模型
 */
namespace app\common\model;

class InviteUserModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'invite_user';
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
     * 关联邀请用户表
     * @param
     * @return \think\model\relation\BelongsTo
     */
    public function inviteUser()
    {
        return $this->belongsTo('UserModel', 'inviter_user_id', 'id');
    }
    /**
     * 获取IP
     * @param string $value 值
     * @return string
     */
    public function getIpAttr($value)
    {
        return long2ip($value);
    }
    /**
     * 存IP
     * @param string $value 值
     * @return int
     */
    public function setIpAttr($value)
    {
        return bindec(decbin(ip2long($value)));
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [];
        if (empty($data['id'])) {
            $save_data['user_id'] = $data['user_id'] ?? 0;
            $save_data['inviter_user_id'] = $data['inviter_user_id'] ?? 0;
            $save_data['meta_info'] = $data['meta_info'] ?? '';
            $save_data['ip'] = $data['ip'] ?? 0;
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
        if (!empty($data['inviter_user_id'])) {
            $where[] = ['inviter_user_id', '=', $data['inviter_user_id']];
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
