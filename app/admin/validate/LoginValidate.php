<?php
/**
 * 登录注册、找回密码校验
 */
namespace app\admin\validate;

use think\Validate;

class LoginValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'username' => 'require|length:4,20',
        'pwd' => 'require|length:6,32'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'username.require' => '请输入用户名',
        'username.length' => '用户名格式不正确，仅允许4到20个字符',
        'pwd.require' => '请输入密码',
        'pwd.length' => '密码格式不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'pwd' => ['username', 'pwd']
    ];
}
