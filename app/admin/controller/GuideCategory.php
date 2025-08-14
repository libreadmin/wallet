<?php
/**
 * 指南类别
 */
namespace app\admin\controller;

use app\admin\model\GuideCategoryModel;

class GuideCategory extends BaseController
{
    /**
     * 类别
     * @param int|string $type 类型，1安全知识，2资产，3币种，4密钥
     * @return \think\response\Json
     */
    public function category($type = 0)
    {
        $guide_category_list = GuideCategoryModel::getAll($type);
        return $this->json(200, 'Success', $guide_category_list);
    }
    /**
     * 列表
     * @param int $page 页码
     * @param int|string $type 类型，1安全知识，2资产，3币种，4密钥
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $type = 0, $keywords = '')
    {
        $post_data = $this->request->post();
        $guide_category_list = GuideCategoryModel::getList($page, $post_data);
        return $this->json(200, 'Success', $guide_category_list);
    }
    /**
     * 添加
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @param string $name_cn 中文名称
     * @param string $name_en 英文名称
     * @param string $name_kor 韩文名称
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($type = 0, $name_cn = '', $name_en = '', $name_kor = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideCategoryValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        $post_data['admin_id'] = $this->request->admin['id'];
        if (GuideCategoryModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id 帮助ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $guide_category_info = GuideCategoryModel::getInfo($id);
        return $this->json(200, 'Success', $guide_category_info);
    }
    /**
     * 编辑
     * @param int $type 类型，1安全知识，2资产，3币种，4密钥
     * @param string $name_cn 中文名称
     * @param string $name_en 英文名称
     * @param string $name_kor 韩文名称
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $type = 0, $name_cn = '', $name_en = '', $name_kor = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideCategoryValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $guide_category_info = GuideCategoryModel::detail($id, 'id');
        if (empty($guide_category_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (GuideCategoryModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 指南类别ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'GuideCategoryValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $guide_category_info = GuideCategoryModel::detail($id, 'id');
        if (empty($guide_category_info)) {
            return $this->json(400, '未查到数据');
        }
        if (GuideCategoryModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
