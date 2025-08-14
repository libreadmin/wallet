<?php
/**
 * 协议
 */
namespace app\admin\controller;

use app\admin\model\AgreementModel;

class Agreement extends BaseController
{
    /**
     * 详情
     * @param int $type 类型
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function info($type = 0, $language = '')
    {
        $data = AgreementModel::getItem($type, $language);
        return $this->json(200, 'Success', $data);
    }
    /**
     * 编辑
     * @param int $type 类型
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $content 内容
     * @return \think\response\Json
     */
    public function submit($type = 0, $language = '', $content = '')
    {
        $validate = $this->validate($this->request->post(), 'AgreementValidate.submit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $agreement_info = AgreementModel::getItem($type, $language);
        if ($agreement_info['content'] == $content) {
            return $this->json(200, '编辑成功');
        }
        if (AgreementModel::submit($type, $language, $content)) {
            return $this->json(200, '编辑成功');
        }
        return $this->json(400, '编辑失败');
    }
}
