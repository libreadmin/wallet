<?php
/**
 * 版本校验
 */
namespace app\admin\validate;

use think\Validate;

class VersionValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'type' => 'require|in:1,2',
        'is_force' => 'require|in:0,1',
        'version_name' => 'require|regex:[a-zA-Z]*([0-9]\.)*[0-9]+',
        'version_code' => 'require|number',
        'url' => 'require',
        'title_cn' => 'require',
        'title_en' => 'require',
        'title_kor' => 'require',
        'title_jp' => 'require',
        'title_cht' => 'require',
        'content_cn' => 'require',
        'content_en' => 'require',
        'content_kor' => 'require',
        'content_jp' => 'require',
        'content_cht' => 'require'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'ids.require' => '请输入ID',
        'id.require' => '请输入ID',
        'id.number' => 'ID不正确',
        'type.require' => '请输入类别',
        'type.in' => '类别不正确',
        'is_force.require' => '请输入是否强制更新',
        'is_force.in' => '是否强制更新不正确',
        'version_name.require' => '请输入版本名称',
        'version_name.regex' => '版本名称不正确',
        'version_code.require' => '请输入版本号',
        'version_code.number' => '版本号不正确',
        'url.require' => '请输入地址',
        'title_cn.require' => '请输入更新标题（中文）',
        'title_en.require' => '请输入更新标题（英文）',
        'title_kor.require' => '请输入更新标题（韩文）',
        'title_jp.require' => '请输入更新标题（日文）',
        'title_cht.require' => '请输入更新标题（繁体）',
        'content_cn.require' => '请输入更新内容（中文）',
        'content_en.require' => '请输入更新内容（英文）',
        'content_kor.require' => '请输入更新内容（韩文）',
        'content_jp.require' => '请输入更新内容（日文）',
        'content_cht.require' => '请输入更新内容（繁体）'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['type', 'is_force', 'version_name', 'version_code', 'url', 'title_cn', 'title_en', 'title_kor', 'title_jp', 'title_cht', 'content_cn', 'content_en', 'content_kor', 'content_jp', 'content_cht'],
        'edit' => ['id', 'type', 'is_force', 'version_name', 'version_code', 'url', 'title_cn', 'title_en', 'title_kor', 'title_jp', 'title_cht', 'content_cn', 'content_en', 'content_kor', 'content_jp', 'content_cht'],
        'del' => ['id']
    ];
}
