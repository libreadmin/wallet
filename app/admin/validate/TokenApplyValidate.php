<?php
/**
 * 上币申请校验
 */
namespace app\admin\validate;

use think\Validate;

class TokenApplyValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'id' => 'require|number',
        'status' => 'require|in:1,2',
        'fail_cause' => 'requireIf:status,2',
        'is_top' => 'requireIf:status,1|in:0,1'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'id.require' => '请输入企业认证ID',
        'id.number' => '企业认证ID不正确',
        'status.require' => '请输入密码状态',
        'status.in' => '状态格式不正确',
        'fail_cause.requireIf' => '请输入驳回原因',
        'is_top.requireIf' => '请选择是否同步到热门',
        'is_top.in' => '同步到热门格式不正确'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'verify' => ['id', 'status', 'fail_cause', 'is_top']
    ];
}
