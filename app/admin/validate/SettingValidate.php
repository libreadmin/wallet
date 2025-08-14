<?php
/**
 * 设置校验
 */
namespace app\admin\validate;

use think\Validate;

class SettingValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'name' => 'require',
        'logo' => 'require',
        'email' => 'require',
        'default_chain_id' => 'require|number',
        'wallet_default_name' => 'require',
        'miss_default_image' => 'require',
        'user_default_avatar' => 'require',
        'talk_default_message' => 'require',
        'usd' => 'require|float',
        'cny' => 'require|float',
        'jpy' => 'require|float',
        'krw' => 'require|float',
        'banner' => 'require'
  ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'name.require' => '请输入名称',
        'logo.require' => '请输入LOGO',
        'email.require' => '请输入邮箱',
        'default_chain_id.require' => '请输入默认链ID',
        'default_chain_id.number' => '默认链ID不正确',
        'wallet_default_name.require' => '请输入默认钱包名称',
        'miss_default_image.require' => '请输入无图时默认图片',
        'user_default_avatar.require' => '请输入用户默认头像',
        'talk_default_message.require' => '请输入系统聊天默认留言内容',
        'usd.require' => '请输入美元汇率',
        'usd.float' => '美元汇率不正确',
        'cny.require' => '请输入人民币汇率',
        'cny.float' => '默认人民币汇率',
        'jpy.require' => '请输入日元汇率',
        'jpy.float' => '日元汇率不正确',
        'krw.require' => '请输入韩元汇率',
        'krw.float' => '韩元汇率不正确',
        'banner.require' => '轮播图至少上传一张'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'set_base' => ['name', 'logo', 'email'],
        'set_project' => ['default_chain_id', 'wallet_default_name', 'miss_default_image', 'user_default_avatar', 'talk_default_message'],
        'set_currency' => ['usd', 'cny', 'jpy', 'krw'],
        'set_market' => ['banner']
    ];
}
