<?php
/**
 * 文章校验
 */
namespace app\admin\validate;

use think\Validate;

class ArticleValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'type' => 'require|in:1,2,3,4,5',
        'language' => 'require|in:1,2,3',
        'content' => 'require'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'type.require' => '请输入类别',
        'type.in' => '类别不正确',
        'language.require' => '请输入语言',
        'language.in' => '语言不正确',
        'content.require' => '请输入内容'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'submit' => ['type', 'language', 'content']
    ];
}
