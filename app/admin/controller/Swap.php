<?php
/**
 * SWAP
 */
namespace app\admin\controller;

use app\admin\model\SwapModel;

class Swap extends BaseController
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
        $swap_list = SwapModel::getList($page, $post_data);
        return $this->json(200, 'Success', $swap_list);
    }
    /**
     * 添加
     * @param string $name 名称
     * @param string $website 网址
     * @param string $introduction 介绍
     * @return \think\response\Json
     */
    public function add($name = '', $website = '', $introduction = '')
    {
        $validate = $this->validate($this->request->post(), 'SwapValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (SwapModel::isExist(['name' => $name])) {
            return $this->json(400, 'SWAP已存在，请不要重复添加');
        }
        $post_data = $this->request->post();
        if (SwapModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id SWAP ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $swap_info = SwapModel::getInfo($id);
        return $this->json(200, 'Success', $swap_info);
    }
    /**
     * 编辑
     * @param int $id SWAP ID
     * @param string $name 名称
     * @param string $website 网址
     * @param string $introduction 介绍
     * @return \think\response\Json
     */
    public function edit($id = 0, $name = '', $website = '', $introduction = '')
    {
        $validate = $this->validate($this->request->post(), 'SwapValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (SwapModel::isExist(['name' => $name], $id)) {
            return $this->json(400, 'SWAP已存在，请不要重复添加');
        }
        $swap_info = SwapModel::detail($id, 'id');
        if (empty($swap_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (SwapModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id SWAP ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'SwapValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $swap_info = SwapModel::detail($id, 'id');
        if (empty($swap_info)) {
            return $this->json(400, '未查到数据');
        }
        if (SwapModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
