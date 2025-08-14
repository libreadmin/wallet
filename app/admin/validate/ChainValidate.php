<?php
/**
 * 链校验
 */
namespace app\admin\validate;

use think\Validate;

class ChainValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'rpc_url' => 'require|url',
        'rpc_name' => 'require',
        'chainid' => 'require|number',
        'name' => 'require',
        'full_name' => 'require',
        'token_image' => 'url',
        'token_name' => 'require',
        'symbol' => 'require',
        'image' => 'url',
        'transaction_explorer_url' => 'url',
        'explorer_api' => 'url',
        'is_main' => 'require|in:0,1',
        'sort' => 'number'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'ids.require' => '请输入ID',
        'id.require' => '请输入ID',
        'id.number' => 'ID不正确',
        'rpc_url.require' => '请输入RPC地址',
        'rpc_url.url' => 'RPC地址不正确',
        'rpc_name.require' => '请输入RPC名称',
        'chainid.require' => '请输入链ID',
        'chainid.number' => '链ID不正确',
        'name.require' => '请输入链名称',
        'full_name.require' => '请输入链全称',
        'token_image.url' => '主币图片地址不正确',
        'token_name.require' => '请输入主币名称',
        'symbol.require' => '请输入符号',
        'image.url' => '公链图片地址不正确',
        'transaction_explorer_url.url' => '区块浏览器地址不正确',
        'explorer_api.url' => 'API地址不正确',
        'is_main.require' => '请输入是否主网',
        'is_main.number' => '是否主网不正确',
        'sort.number' => '排序不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['rpc_url', 'rpc_name', 'chainid', 'name', 'full_name', 'token_image', 'token_name', 'symbol', 'image', 'transaction_explorer_url', 'explorer_api', 'is_main', 'sort'],
        'edit' => ['id', 'chainid', 'name', 'full_name', 'token_image', 'token_name', 'symbol', 'image', 'transaction_explorer_url', 'explorer_api', 'is_main', 'sort'],
        'del' => ['id']
    ];
}
