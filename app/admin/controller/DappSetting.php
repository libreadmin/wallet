<?php
/**
 * DAPP浏览器设置
 */
namespace app\admin\controller;

use app\admin\model\DappSettingModel;

class DappSetting extends BaseController
{
    /**
     * 列表
     * @param
     * @return \think\response\Json
     */
    public function all()
    {
        $dapp_setting_list = DappSettingModel::getAll();
        return $this->json(200, 'Success', $dapp_setting_list);
    }
    /**
     * 详情
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function info($language = '')
    {
        $data = DappSettingModel::getInfo($language);
        return $this->json(200, 'Success', $data);
    }
    /**
     * 保存
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $banner 轮播图
     * @param string $warning 风险提示
     * @return \think\response\Json
     */
    public function save($language = '', $banner = [], $warning = '')
    {
        $validate = $this->validate($this->request->post(), 'DappSettingValidate.save');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappSettingModel::saveSetting($language, $banner, $warning)) {
            return $this->json(200, '保存成功');
        } else {
            return $this->json(400, '保存失败');
        }
    }
}
