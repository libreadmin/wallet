<?php
/**
 * SWAP校验
 */
namespace app\admin\validate;

use think\Validate;

class SwapValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'name' => 'require',
        'website' => 'url',
        'introduction' => 'max:5000'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'ids.require' => '请输入ID',
        'id.require' => '请输入ID',
        'id.number' => 'ID不正确',
        'name.require' => '请输入名称',
        'website.url' => '网址不正确',
        'introduction.max' => '介绍不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['name', 'website', 'introduction'],
        'edit' => ['id', 'name', 'website', 'introduction'],
        'del' => ['id']
    ];
}
