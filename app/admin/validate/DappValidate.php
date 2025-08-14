<?php
/**
 * DAPP浏览器校验
 */
namespace app\admin\validate;

use think\Validate;

class DappValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'ids' => 'require',
        'id' => 'require|number',
        'type' => 'require|array',
        'chainid' => 'require|array',
        'image' => 'require',
        'name_cn' => 'require',
        'name_en' => 'require',
        'name_kor' => 'require',
        'name_jp' => 'require',
        'name_cht' => 'require',
        'description_cn' => 'require',
        'description_en' => 'require',
        'description_kor' => 'require',
        'description_jp' => 'require',
        'description_cht' => 'require',
        'url' => 'require',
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
        'type.require' => '请输入类型',
        'type.array' => '类型不正确',
        'chainid.require' => '请输入链ID',
        'chainid.array' => '链ID不正确',
        'image.require' => '请输入图标',
        'name_cn.require' => '请输入中文名称',
        'name_en.require' => '请输入英文名称',
        'name_kor.require' => '请输入韩文名称',
        'name_jp.require' => '请输入日文名称',
        'name_cht.require' => '请输入繁体中文名称',
        'description_cn.require' => '请输入中文描述',
        'description_en.require' => '请输入英文描述',
        'description_kor.require' => '请输入韩文描述',
        'description_jp.require' => '请输入日文描述',
        'description_cht.require' => '请输入繁体中文描述',
        'url.require' => '请输入地址',
        'is_recommend.require' => '请输入是否推荐',
        'is_recommend.number' => '是否推荐不正确',
        'sort.number' => '排序不正确',
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'add' => ['type', 'chainid', 'image', 'name_cn', 'name_en', 'name_kor', 'name_jp', 'name_cht', 'description_cn', 'description_en', 'description_kor', 'description_jp', 'description_cht', 'url', 'is_recommend', 'sort'],
        'edit' => ['id', 'type', 'chainid', 'image', 'name_cn', 'name_en', 'name_kor', 'name_jp', 'name_cht', 'description_cn', 'description_en', 'description_kor', 'description_jp', 'description_cht', 'url', 'is_recommend', 'sort'],
        'del' => ['id']
    ];
}
