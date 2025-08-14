<?php
/**
 * 指南
 */
namespace app\admin\controller;

use app\admin\model\GuideModel;

class Guide extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param int|string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int|string $type 类型，1安全知识，2资产，3币种，4密钥
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $language = '', $type = 0, $keywords = '')
    {
        $post_data = $this->request->post();
        $guide_list = GuideModel::getList($page, $post_data);
        return $this->json(200, 'Success', $guide_list);
    }
    /**
     * 添加
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @param int $guide_category 指南类别
     * @param string $title 标题
     * @param string $content 内容
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($language = '', $type = 0, $guide_category = 0, $title = '', $content = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        $post_data['admin_id'] = $this->request->admin['id'];
        if (GuideModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id 指南ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $guide_info = GuideModel::getInfo($id);
        return $this->json(200, 'Success', $guide_info);
    }
    /**
     * 编辑
     * @param int $id 指南ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @param int $guide_category 指南类别
     * @param string $title 标题
     * @param string $content 内容
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $language = '', $type = 0, $guide_category = 0, $title = '', $content = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $guide_info = GuideModel::detail($id, 'id');
        if (empty($guide_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (GuideModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 指南ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $guide_info = GuideModel::detail($id, 'id');
        if (empty($guide_info)) {
            return $this->json(400, '未查到数据');
        }
        if (GuideModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
