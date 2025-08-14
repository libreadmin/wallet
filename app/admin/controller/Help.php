<?php
/**
 * 帮助
 */
namespace app\admin\controller;

use app\admin\model\HelpModel;

class Help extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $language = '', $keywords = '')
    {
        $post_data = $this->request->post();
        $help_list = HelpModel::getList($page, $post_data);
        return $this->json(200, 'Success', $help_list);
    }
    /**
     * 添加
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $title 标题
     * @param string $description 描述
     * @param string $content 描述
     * @param int $is_common 是否常用，0否，1是
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($language = '', $title = '', $description = '', $content = '', $is_common = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'HelpValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        if (HelpModel::add($post_data)) {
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
        $help_info = HelpModel::getInfo($id);
        return $this->json(200, 'Success', $help_info);
    }
    /**
     * 编辑
     * @param int $id 帮助ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $title 标题
     * @param string $description 描述
     * @param string $content 描述
     * @param int $is_common 是否常用，0否，1是
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $language = '', $title = '', $description = '', $content = '', $is_common = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'HelpValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $help_info = HelpModel::detail($id, 'id');
        if (empty($help_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (HelpModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 帮助ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'HelpValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $help_info = HelpModel::detail($id, 'id');
        if (empty($help_info)) {
            return $this->json(400, '未查到数据');
        }
        if (HelpModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
