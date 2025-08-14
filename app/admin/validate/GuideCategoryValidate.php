<?php
/**
 * 指南类别校验
 */
namespace app\admin\validate;

use think\Validate;

class GuideCategoryValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'type' => 'require|in:1,2,3,4',
        'name_cn' => 'require',
        'name_en' => 'require',
        'name_kor' => 'require',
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
        'type.require' => '请输入类型',
        'type.in' => '类型不正确',
        'name_cn.require' => '请输入中文名称',
        'name_en.require' => '请输入英文名称',
        'name_kor.require' => '请输入详情韩文名称',
        'sort.number' => '排序不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['type', 'name_cn', 'name_en', 'name_kor', 'sort'],
        'edit' => ['id', 'type', 'name_cn', 'name_en', 'name_kor', 'sort'],
        'del' => ['id']
    ];
}
