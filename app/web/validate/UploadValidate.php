<?php
/**
 * 上传校验
 */
namespace app\web\validate;

use think\Validate;

class UploadValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'file' => 'file|fileSize:10240000|fileExt:jpg,jpeg,png'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'file.file' => '请上传图片',
        'file.fileSize' => '图片过大，请压缩后再上传',
        'file.fileExt' => '不支持的文件格式'
    ];
    /**
     * 定义场景
     * @var array
     */
    protected $scene = [
        'image' => ['file']
    ];
}
