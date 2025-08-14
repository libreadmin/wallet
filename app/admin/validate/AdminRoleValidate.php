<?php
/**
 * 管理员角色校验
 */
namespace app\admin\validate;

use think\Validate;

class AdminRoleValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'id' => 'require|number',
        'name' => 'require|max:60',
        'description' => 'require|max:200',
        'access' => 'require|array'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'id.require' => '请输入ID',
        'id.number' => 'ID格式不正确',
        'name.require' => '请输入角色名',
        'name.max' => '角色名最多只能60个字',
        'description.require' => '请输入描述',
        'description.max' => '描述最多只能200个字',
        'access.require' => '请输入权限',
        'access.array' => '权限格式不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['name', 'description', 'access'],
        'edit' => ['id', 'name', 'description', 'access'],
        'del' => ['id']
    ];
}
