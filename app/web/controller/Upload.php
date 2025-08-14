<?php
/**
 * 上传
 */
namespace app\web\controller;

use app\common\service\UploadService;
use think\exception\ValidateException;
use think\facade\Config;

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
                return $this->json(400, 'Fail');
            }
        } catch (ValidateException $e) {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 上传图片
     * @param string $contents 图片内容
     * @return \think\response\Json
     */
    public function save_im_avatar($name = '', $contents = '')
    {
        if (empty($contents)) {
            return $this->json(400, '未找到文件');
        }
        try {
            $file_path = ROOT_PATH() . 'public/storage/im/avatar/' . $name;
            file_put_contents($file_path, base64_decode($contents));
            $file_url = Config::get('app.app_host') . Config::get('filesystem.disks.public.url') . '/im/avatar/' . $name;
            return $this->json(200, 'Success', ['url' => $file_url]);
        } catch (ValidateException $e) {
            return $this->json(400, 'Fail');
        }
    }
}
