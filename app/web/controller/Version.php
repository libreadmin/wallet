<?php
/**
 * 版本号
 */
namespace app\web\controller;

use app\web\model\VersionModel;

class Version extends BaseController
{
    /**
     * 获取更新版本
     * @param string $type 类型，android安卓，iosIOS
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function appUpdate($type = '', $language = '')
    {
        if ($type == 'android') {
            $type = '1';
        } elseif ($type == 'ios') {
            $type = '2';
        } else {
            return $this->json(400, 'Parameter error');
        }
        if ($language != 'cn' && $language != 'en' && $language != 'kor' && $language != 'jp' && $language != 'cht') {
            return $this->json(400, 'Parameter error');
        }
        $version_info = VersionModel::getVersion($type, $language);
        return $this->json(200, 'Success', $version_info);
    }
}
