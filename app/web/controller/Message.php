<?php
/**
 * 消息
 */
namespace app\web\controller;

use app\web\model\MessageModel;

class Message extends BaseController
{
    /**
     * 获取列表
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function list($language = '')
    {
        if ($language != 'cn' && $language != 'en' && $language != 'kor' && $language != 'jp' && $language != 'cht') {
            return $this->json(400, 'Parameter error');
        }
        $message_list = MessageModel::getAll($language);
        return $this->json(200, 'Success', [
            'message' => $message_list
        ]);
    }
    /**
     * 获取详情
     * @param int $id 消息ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function detail($id = '', $language = '')
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $message_info = MessageModel::getDetail($id, $language);
        return $this->json(200, 'Success', $message_info);
    }
}
