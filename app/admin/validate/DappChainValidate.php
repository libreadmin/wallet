<?php
/**
 * DAPP链校验
 */
namespace app\admin\validate;

use think\Validate;

class DappChainValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'chainid' => 'require',
        'name' => 'require',
        'image_color' => 'require',
        'image_grey' => 'require',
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
        'name.require' => '请输入名称',
        'image_color.require' => '请输入彩色图片',
        'image_grey.require' => '请输入灰色图片',
        'sort.number' => '排序不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['chainid', 'name', 'image_color', 'image_grey', 'sort'],
        'edit' => ['id', 'chainid', 'name', 'image_color', 'image_grey', 'sort'],
        'del' => ['id']
    ];
}
