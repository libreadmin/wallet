<?php
/**
 * RPC地址校验
 */
namespace app\admin\validate;

use think\Validate;

class RpcValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'chainid' => 'require|number',
        'rpc_url' => 'require|url',
        'name' => 'require',
        'is_default' => 'require|number',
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
        'chainid.require' => '请输入链ID',
        'chainid.number' => '链ID不正确',
        'rpc_url.require' => '请输入RPC地址',
        'rpc_url.url' => 'RPC地址不正确',
        'name.require' => '请输入名称',
        'is_default.require' => '请输入是否默认',
        'is_default.number' => '是否默认不正确',
        'sort.number' => '排序不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['chainid', 'rpc_url', 'name', 'is_default', 'sort'],
        'edit' => ['id', 'chainid', 'rpc_url', 'name', 'is_default', 'sort'],
        'del' => ['id']
    ];
}
