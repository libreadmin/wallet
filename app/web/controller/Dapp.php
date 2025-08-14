<?php
/**
 * DAPP浏览器
 */
namespace app\web\controller;

use app\web\model\DappModel;
use app\web\model\DappTypeModel;
use app\web\model\DappChainModel;
use app\web\model\DappSettingModel;

class Dapp extends BaseController
{
    /**
     * 获取类别
     * @param
     * @return \think\response\Json
     */
    public function getAllType()
    {
        $type_list = DappTypeModel::getAll();
        return $this->json(200, 'Success', [
            'dapp_type' => $type_list
        ]);
    }
    /**
     * 获取链
     * @param
     * @return \think\response\Json
     */
    public function getAllChain()
    {
        $chain_list = DappChainModel::getAll();
        return $this->json(200, 'Success', [
            'chain' => $chain_list
        ]);
    }
    /**
     * 获取首页推荐
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function getRecommend($language = '')
    {
        $language = trim($language);
        if (empty($language)) {
            return $this->json(400, 'Parameter error');
        }
        if (!($language == 'cn' || $language == 'en' || $language == 'kor' || $language == 'jp' || $language == 'cht')) {
            return $this->json(200, 'Parameter error');
        }
        $type_list = DappTypeModel::getRecommend();
        foreach ($type_list as &$type_info) {
            $type_info['list'] = DappModel::getRecommend($language, $type_info['id']);
        }
        $setting_info = DappSettingModel::getByLanguage($language);
        return $this->json(200, 'Success', [
            'dapp' => $type_list,
            'banner' => $setting_info['banner']
        ]);
    }
    /**
     * 获取列表
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型
     * @param int $chainid 链ID
     * @param string $keywords 关键词
     * @return \think\response\Json
     */
    public function getList($language = '', $type = 0, $chainid = 0, $keywords = '')
    {
        $language = trim($language);
        $type = trim($type);
        $chainid = trim($chainid);
        $keywords = trim($keywords);
        if (empty($language) || empty($type) || !is_numeric($type)) {
            return $this->json(400, 'Parameter error');
        }
        if (!($language == 'cn' || $language == 'en' || $language == 'kor' || $language == 'jp' || $language == 'cht')) {
            return $this->json(200, 'Parameter error');
        }
        $dapp_list = DappModel::getAll($language, $type, $chainid, $keywords);
        return $this->json(200, 'Success', [
            'dapp' => $dapp_list
        ]);
    }
    /**
     * 获取详情
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $id DAPP浏览器ID
     * @return \think\response\Json
     */
    public function getDetail($language = '', $id = '')
    {
        $language = trim($language);
        $id = trim($id);
        if (empty($language) || empty($id) || !is_numeric($id)) {
            return $this->json(400, 'Parameter error');
        }
        if (!($language == 'cn' || $language == 'en' || $language == 'kor' || $language == 'jp' || $language == 'cht')) {
            return $this->json(200, 'Parameter error');
        }
        $dapp_info = DappModel::getById($id, $language);
        if ($dapp_info) {
            $dapp_setting_info = DappSettingModel::getByLanguage($language);
            $dapp_info['warning'] = $dapp_setting_info ? $dapp_setting_info['warning'] : '';
            return $this->json(200, 'Success', $dapp_info);
        }
        return $this->json(400, 'No data');
    }
}
