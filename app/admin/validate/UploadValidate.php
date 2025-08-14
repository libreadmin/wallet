<?php
/**
 * 上传校验
 */
namespace app\admin\validate;

use think\Validate;

class UploadValidate extends Validate
{
    /**
     * 定义验证规则
     * @var array
     */
    protected $rule = [
        'file' => 'file|fileSize:104857600'
    ];
    /**
     * 定义错误信息
     * @var array
     */
    protected $message = [
        'file.file' => '请上传文件',
        'file.fileSize' => '文件过大，最大仅能上传100M',
        'file.fileExt' => '不支持的文件格式'
    ];
    /**
     * 定义上传图片场景
     * @param
     * @return UploadValidate
     */
    public function sceneImage()
    {
        return $this->append('file', 'fileExt:jpg,jpeg,png');
    }
    /**
     * 定义上传文件场景
     * @param
     * @return UploadValidate
     */
    public function sceneFile()
    {
        return $this->append('file', 'fileExt:apk');
    }
}
