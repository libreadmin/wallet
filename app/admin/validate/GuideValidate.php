<?php
/**
 * 指南校验
 */
namespace app\admin\validate;

use think\Validate;

class GuideValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'language' => 'require|in:1,2,3',
        'type' => 'require|in:1,2,3,4',
        'guide_category' => 'require|number',
        'title' => 'require',
        'content' => 'require',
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
        'language.require' => '请输入语言',
        'language.in' => '语言不正确',
        'type.require' => '请输入类型',
        'type.in' => '类型不正确',
        'guide_category.require' => '请输入类别',
        'guide_category.number' => '类别不正确',
        'title.require' => '请输入标题',
        'content.require' => '请输入详情内容',
        'sort.number' => '排序不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['language', 'type', 'guide_category', 'title', 'content', 'sort'],
        'edit' => ['id', 'language', 'type', 'guide_category', 'title', 'content', 'sort'],
        'del' => ['id']
    ];
}
