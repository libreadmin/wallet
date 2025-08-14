<?php
/**
 * 管理员校验
 */
namespace app\admin\validate;

use think\Validate;
use app\admin\model\AdminModel;

class AdminValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'id' => 'require|number',
        'role_id' => 'require|number',
        'username' => 'require|length:4,20|checkUsername',
        'name' => 'require',
        'password' => 'require|length:6,32',
        'status' => 'require|in:0,1',
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'id.require' => '请输入ID',
        'id.number' => 'ID格式不正确',
        'role_id.require' => '请输入角色',
        'role_id.number' => '角色格式不正确',
        'username.require' => '请输入用户名',
        'username.length' => '用户名格式不正确，仅允许4到20个字符',
        'username.checkUsername' => '用户名已存在',
        'name.require' => '请输入姓名',
        'password.require' => '请输入密码',
        'password.length' => '密码格式不正确',
        'status.require' => '请输入状态',
        'status.in' => '状态格式不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['username', 'password', 'name', 'role_id'],
        'edit' => ['id', 'username', 'name', 'role_id'],
        'del' => ['id'],
        'pwd' => ['id', 'password'],
        'status' => ['id', 'status'],
        'my_pwd' => ['password']
    ];
    /**
     * 校验用户名是否存在
     * @param string $value 验证数据
     * @param string $rule 验证规则
     * @param array $data 全部数据
     * @return bool
     */
    protected function checkUsername($value, $rule, $data = [])
    {
        $id = $data['id'] ?? 0;
        if (AdminModel::checkUsernameExist($data['username'], $id)) {
            return false;
        }
        return true;
    }
}
