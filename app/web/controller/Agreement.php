<?php
/**
 * 协议
 */
namespace app\web\controller;

use app\web\model\AgreementModel;
use app\web\model\SettingModel;

class Agreement extends BaseController
{
    /**
     * 隐私政策
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function privacy_policy($language = '')
    {
        $setting_base_info = SettingModel::getItem('base');
        $data = AgreementModel::getItem(2, $language);
        $html = '<!DOCTYPE html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=0.5,maximum-scale=1.5,user-scalable-no">
    <meta name="format-detection" content="telephone=no, email=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <title>' . $setting_base_info['name'] . '</title>
</head>
<body>';
        $html .= $data['content'];
        $html .= '</body>
</html>';
        return response($html);
    }
    /**
     * 协议详情
     * @param string $type 类型，1使用协议，2隐私协议
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function detail($type = 0, $language = '')
    {
        $data = AgreementModel::getItem($type, $language);
        return $this->json(200, 'Success', $data);
    }
}
