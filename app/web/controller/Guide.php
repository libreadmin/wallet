<?php
/**
 * 指南
 */
namespace app\web\controller;

use app\web\model\GuideModel;

class Guide extends BaseController
{
    /**
     * 获取列表
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @return \think\response\Json
     */
    public function list($language = '', $type = 0)
    {
        $param_data = $this->request->param();
        $language = $this->language2number($language);
        $guide_list = GuideModel::getALl($type, $language);
        return $this->json(200, 'Success', $guide_list);
    }
    /**
     * 获取详情
     * @param int $id 指南ID
     * @return \think\response\Json
     */
    public function detail($id = '')
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $guide_info = GuideModel::getDetail($id);
        return $this->json(200, 'Success', $guide_info);
    }
    /**
     * 语言文本转数字
     * @param string $text 文本
     * @return int
     */
    private function language2number($text = '')
    {
        switch ($text) {
            case 'cn':
                $value = 1;
                break;
            case 'en':
                $value = 2;
                break;
            case 'kor':
                $value = 3;
                break;
            default:
                $value = 0;
        }
        return $value;
    }
}
