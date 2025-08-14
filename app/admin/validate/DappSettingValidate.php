<?php
/**
 * DAPP设置校验
 */
namespace app\admin\validate;

use think\Validate;

class DappSettingValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'language' => 'require|in:cn,en,kor,jp,cht',
        'banner' => 'require|array',
        'warning' => 'require'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'language.require' => '请输入语言',
        'language.in' => '语言不正确',
        'banner.require' => '请输入轮播图',
        'banner.array' => '轮播图不正确',
        'warning.require' => '请输入风险提示'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'edit' => ['language', 'banner', 'warning']
    ];
}
