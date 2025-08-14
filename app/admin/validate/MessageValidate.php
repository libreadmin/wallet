<?php
/**
 * 消息校验
 */
namespace app\admin\validate;

use think\Validate;

class MessageValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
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
        'title_cn.require' => '请输入中文标题',
        'title_en.require' => '请输入英文标题',
        'title_kor.require' => '请输入韩文标题',
        'title_jp.require' => '请输入日文标题',
        'title_cht.require' => '请输入繁体中文标题',
        'content_cn.require' => '请输入中文内容',
        'content_en.require' => '请输入英文内容',
        'content_kor.require' => '请输入韩文内容',
        'content_jp.require' => '请输入日文内容',
        'content_cht.require' => '请输入繁体中文内容',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['title_cn', 'title_en', 'title_kor', 'title_jp', 'title_cht', 'content_cn', 'content_en', 'content_kor', 'content_jp', 'content_cht'],
        'edit' => ['id', 'title_cn', 'title_en', 'title_kor', 'title_jp', 'title_cht', 'content_cn', 'content_en', 'content_kor', 'content_jp', 'content_cht'],
        'del' => ['id']
    ];
}
