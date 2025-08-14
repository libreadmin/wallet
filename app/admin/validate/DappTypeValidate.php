<?php
/**
 * DAPP类型校验
 */
namespace app\admin\validate;

use think\Validate;

class DappTypeValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'name' => 'require',
        'is_recommend' => 'require|in:0,1',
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
        'name.require' => '请输入名称',
        'is_recommend.require' => '请输入是否推荐',
        'is_recommend.number' => '是否推荐不正确',
        'sort.number' => '排序不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['name', 'is_recommend', 'sort'],
        'edit' => ['id', 'name', 'is_recommend', 'sort'],
        'del' => ['id']
    ];
}
