<?php
/**
 * 上传
 */
namespace app\admin\controller;

use app\common\service\UploadService;
use think\exception\ValidateException;

class Upload extends BaseController
{
    /**
     * 上传图片
     * @param
     * @return \think\response\Json
     */
    public function image()
    {
        if (empty($this->request->file())) {
            return $this->json(400, '未找到文件');
        }
        try {
            $validate = $this->validate($this->request->file(), 'UploadValidate.image');
            if ($validate !== true) {
                return $this->json(400, $validate);
            }
            $file_name = UploadService::uploadFile($this->request->file('file'));
            if ($file_name) {
                $data = [
                    'url' => UploadService::getUrl($file_name)
                ];
                return $this->json(200, 'Success', $data);
            } else {
                return $this->json(400, '上传失败');
            }
        } catch (ValidateException $e) {
            return $this->json(400, '上传失败');
        }
    }
    /**
     * 上传文件
     * @param
     * @return \think\response\Json
     */
    public function file()
    {
        if (empty($this->request->file())) {
            return $this->json(400, '未找到文件');
        }
        try {
            $validate = $this->validate($this->request->file(), 'UploadValidate.file');
            if ($validate !== true) {
                return $this->json(400, $validate);
            }
            $file_name = UploadService::uploadFile($this->request->file('file'));
            if ($file_name) {
                $data = [
                    'url' => UploadService::getUrl($file_name)
                ];
                return $this->json(200, 'Success', $data);
            } else {
                return $this->json(400, '上传失败');
            }
        } catch (ValidateException $e) {
            return $this->json(400, '上传失败');
        }
    }
}
