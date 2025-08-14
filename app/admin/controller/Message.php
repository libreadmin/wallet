<?php
/**
 * 消息
 */
namespace app\admin\controller;

use app\admin\model\MessageModel;

class Message extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $keywords = '')
    {
        $post_data = $this->request->post();
        $message_list = MessageModel::getList($page, $post_data);
        return $this->json(200, 'Success', $message_list);
    }
    /**
     * 添加
     * @param string $title_cn 中文标题
     * @param string $title_en 英文标题
     * @param string $title_kor 韩文标题
     * @param string $title_jp 日文标题
     * @param string $title_cht 繁体中文标题
     * @param string $content_cn 中文内容
     * @param string $content_en 英文内容
     * @param string $content_kor 韩文内容
     * @param string $content_jp 日文内容
     * @param string $content_cht 繁体中文内容
     * @return \think\response\Json
     */
    public function add($title_cn = '', $title_en = '', $title_kor = '', $title_jp = '', $title_cht = '', $content_cn = '', $content_en = '', $content_kor = '', $content_jp = '', $content_cht = '')
    {
        $validate = $this->validate($this->request->post(), 'MessageValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        $post_data['admin_id'] = $this->request->admin['id'];
        if (MessageModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id 消息ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $message_info = MessageModel::getInfo($id);
        return $this->json(200, 'Success', $message_info);
    }
    /**
     * 编辑
     * @param int $id 消息ID
     * @param string $title_cn 中文标题
     * @param string $title_en 英文标题
     * @param string $title_kor 韩文标题
     * @param string $title_jp 日文标题
     * @param string $title_cht 繁体中文标题
     * @param string $content_cn 中文内容
     * @param string $content_en 英文内容
     * @param string $content_kor 韩文内容
     * @param string $content_jp 日文内容
     * @param string $content_cht 繁体中文内容
     * @return \think\response\Json
     */
    public function edit($id = 0, $title_cn = '', $title_en = '', $title_kor = '', $title_jp = '', $title_cht = '', $content_cn = '', $content_en = '', $content_kor = '', $content_jp = '', $content_cht = '')
    {
        $validate = $this->validate($this->request->post(), 'MessageValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $message_info = MessageModel::detail($id, 'id');
        if (empty($message_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (MessageModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 消息ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'MessageValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $message_info = MessageModel::detail($id, 'id');
        if (empty($message_info)) {
            return $this->json(400, '未查到数据');
        }
        if (MessageModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
