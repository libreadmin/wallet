<?php
/**
 * 代币校验
 */
namespace app\admin\validate;

use think\Validate;

class TokenValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'chainid' => 'require|number',
        'address' => 'require|regex:/^0x[a-fA-F0-9]{40}$/',
        'name' => 'require',
        'symbol' => 'require',
        'decimals' => 'require|number',
        'image' => 'url',
        'introduction' => 'max:2000'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'ids.require' => '请输入ID',
        'id.require' => '请输入ID',
        'id.number' => 'ID不正确',
        'chainid.require' => '请输入链ID',
        'chainid.number' => '链ID不正确',
        'address.require' => '请输入合约地址',
        'address.regex' => '合约地址不正确',
        'name.require' => '请输入名称',
        'symbol.require' => '请输入符号',
        'decimals.require' => '请输入精度',
        'decimals.number' => '精度不正确',
        'image.url' => '图片地址不正确',
        'is_top.require' => '请输入是否热门',
        'is_top.number' => '是否热门不正确',
        'sort.number' => '排序不正确',
        'introduction.max' => '介绍不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['chainid', 'address', 'name', 'symbol', 'decimals', 'image', 'introduction'],
        'edit' => ['id', 'chainid', 'address', 'name', 'symbol', 'decimals', 'image', 'introduction'],
        'del' => ['id'],
        'read_token_info' => ['chainid', 'address']
    ];
}
