<?php
/**
 * 设置
 */
namespace app\admin\controller;

use app\admin\model\SettingModel;
use app\admin\model\ChainModel;

class Setting extends BaseController
{
    /**
     * 获取基本信息
     * @param
     * @return \think\response\Json
     */
    public function get_base()
    {
        $type = 'base';
        $data = SettingModel::getItem($type);
        return $this->json(200, 'success', $data);
    }
    /**
     * 设置基本信息
     * @param string $name 名称
     * @param string $logo Logo
     * @param string $email 联系邮箱
     * @return \think\response\Json
     */
    public function set_base($name = '', $logo = '', $email = '')
    {
        $validate = $this->validate($this->request->post(), 'SettingValidate.set_base');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $type = 'base';
        $post_data = $this->request->post();
        if (SettingModel::editData($type, $post_data)) {
            return $this->json(200, '设置成功');
        } else {
            return $this->json(400, '设置失败');
        }
    }
    /**
     * 获取项目信息
     * @param
     * @return \think\response\Json
     */
    public function get_project()
    {
        $type = 'project';
        $data = SettingModel::getItem($type);
        return $this->json(200, 'success', $data);
    }
    /**
     * 设置项目用基本信息
     * @param
     * @return \think\response\Json
     */
    public function project_save_base()
    {
        $data = [
            'chain' => ChainModel::getOption()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 设置项目信息
     * @param string $default_chain_id 默认链ID
     * @param string $wallet_default_name 钱包默认名称
     * @param string $miss_default_image 无图时默认图片
     * @param string $user_default_avatar 用户默认头像
     * @param string $talk_default_message 系统聊天默认留言内容
     * @return \think\response\Json
     */
    public function set_project($default_chain_id = '', $wallet_default_name = '', $miss_default_image = '', $user_default_avatar = '', $talk_default_message = '')
    {
        $validate = $this->validate($this->request->post(), 'SettingValidate.set_project');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (!ChainModel::isExist(['chainid' => $default_chain_id])) {
            return $this->json(400, '请在系统中选择链ID');
        }
        $type = 'project';
        $post_data = $this->request->post();
        if (SettingModel::editData($type, $post_data)) {
            return $this->json(200, '设置成功');
        } else {
            return $this->json(400, '设置失败');
        }
    }
    /**
     * 获取汇率信息
     * @param
     * @return \think\response\Json
     */
    public function get_currency()
    {
        $type = 'currency';
        $data = SettingModel::getItem($type);
        return $this->json(200, 'success', $data);
    }
    /**
     * 设置汇率信息
     * @param string $usd 美元汇率
     * @param string $cny 人民币汇率
     * @param string $jpy 日元汇率
     * @param string $krw 韩元汇率
     * @return \think\response\Json
     */
    public function set_currency($usd = '', $cny = '', $jpy = '', $krw = '')
    {
        $validate = $this->validate($this->request->post(), 'SettingValidate.set_currency');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $type = 'currency';
        $post_data = $this->request->post();
        if (SettingModel::editData($type, $post_data)) {
            return $this->json(200, '设置成功');
        } else {
            return $this->json(400, '设置失败');
        }
    }
    /**
     * 获取行情信息
     * @param
     * @return \think\response\Json
     */
    public function get_market()
    {
        $type = 'market';
        $data = SettingModel::getItem($type);
        return $this->json(200, 'success', $data);
    }
    /**
     * 设置行情信息
     * @param array $banner 轮播图
     * @return \think\response\Json
     */
    public function set_market($banner = '')
    {
        $validate = $this->validate($this->request->post(), 'SettingValidate.set_market');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $type = 'market';
        $post_data = $this->request->post();
        if (SettingModel::editData($type, $post_data)) {
            return $this->json(200, '设置成功');
        } else {
            return $this->json(400, '设置失败');
        }
    }
}
