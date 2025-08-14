<?php
/**
 * 用户模型
 */
namespace app\common\model;

class UserModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'user';
    /**
     * 关联上级用户表
     * @param
     * @return \think\model\relation\BelongsTo
     */
    public function inviterUser()
    {
        return $this->belongsTo('UserModel', 'inviter_user_id', 'id');
    }
    /**
     * 生成邀请码
     * @param
     * @return string
     */
    public static function makeInvitationCode()
    {
        $code = makeRandCode();
        if (self::checkInvitationCodeExist($code)) {
            $code = self::makeInvitationCode();
        }
        return $code;
    }
    /**
     * 验证邀请码是否重复
     * @param string $invitation_code 邀请码
     * @param string $id 用户ID，如果存在值，则不判断自己
     * @return bool
     */
    public static function checkInvitationCodeExist($invitation_code, $id = '')
    {
        $data = [
            'invitation_code' => $invitation_code
        ];
        if (!empty($id)) {
            $data['id_not'] = $id;
        }
        return static::isExist($data);
    }
    /**
     * md5加密密码
     * @param string $pwd 密码
     * @return string
     */
    public static function makeMd5Pwd($pwd = '')
    {
        return md5(md5($pwd) . 'makePwd');
    }
    /**
     * 加密密码
     * @param string $pwd 密码
     * @return string
     */
    public static function makePwd($pwd = '')
    {
        $pwd = self::makeMd5Pwd($pwd);
        return password_hash($pwd, PASSWORD_BCRYPT);
    }
    /**
     * 校验密码
     * @param string $verify_pwd 要校验的密码密码
     * @param string $pwd 密码
     * @return bool
     */
    public static function verifyPwd($verify_pwd = '', $pwd = '')
    {
        $verify_pwd = self::makeMd5Pwd($verify_pwd);
        return password_verify($verify_pwd, $pwd);
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'nickname' => $data['nickname'] ?? '',
            'avatar' => $data['avatar'] ?? ''
        ];
        if (empty($data['id'])) {
            $save_data['pwd'] = self::makePwd($data['pwd'] ?? '');
            $save_data['account'] = $data['account'] ?? '';
            $save_data['invitation_code'] = self::makeInvitationCode();
            $save_data['inviter_user_id'] = $data['inviter_user_id'] ?? '0';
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
        if (!empty($data['account'])) {
            $where[] = ['account', '=', $data['account']];
        }
        if (!empty($data['invitation_code'])) {
            $where[] = ['invitation_code', '=', $data['invitation_code']];
        }
        if (!empty($data['inviter_user_id'])) {
            $where[] = ['inviter_user_id', '=', $data['inviter_user_id']];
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
