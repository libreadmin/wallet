<?php
/**
 * SWAP PAIR校验
 */
namespace app\admin\validate;

use think\Validate;

class SwapPairValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'swap_id' => 'require|number',
        'chainid' => 'require|number',
        'token0' => 'require|regex:/^0x[a-fA-F0-9]{40}$/',
        'token1' => 'require|regex:/^0x[a-fA-F0-9]{40}$/',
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
        'swap_id.require' => '请输入SWAP',
        'swap_id.number' => 'SWAP不正确',
        'chainid.require' => '请输入链ID',
        'chainid.number' => '链ID不正确',
        'token0.require' => '请输入代币的合约地址',
        'token0.regex' => '代币的合约地址不正确',
        'token1.require' => '请输入代币的合约地址',
        'token1.regex' => '代币的合约地址不正确',
        'sort.number' => '排序不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['swap_id', 'chainid', 'token0', 'token1', 'sort'],
        'edit' => ['id', 'swap_id', 'chainid', 'token0', 'token1', 'sort'],
        'del' => ['id'],
        'token_info' => ['swap_id', 'chainid', 'token0']
    ];
}
