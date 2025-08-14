<?php
/**
 * 用户校验
 */
namespace app\admin\validate;

use think\Validate;

class UserValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'nickname' => 'require',
        'avatar' => 'require'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'ids.require' => '请输入ID',
        'id.require' => '请输入ID',
        'id.number' => 'ID不正确',
        'user_id.require' => '请输入用户ID',
        'user_id.number' => '用户ID不正确',
        'nickname.require' => '请输入昵称',
        'avatar.require' => '请输入头像',
        'content.require' => '请输入内容'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'edit' => ['id', 'nickname', 'avatar'],
        'talk_answer' => ['user_id', 'content']
    ];
}
