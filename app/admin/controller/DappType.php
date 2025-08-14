<?php
/**
 * DAPP浏览器类型
 */
namespace app\admin\controller;

use app\admin\model\DappTypeModel;

class DappType extends BaseController
{
    /**
     * 列表
     * @param int|string $is_recommend 是否推荐，0否，1是
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function all($is_recommend = 0, $keywords = '')
    {
        $post_data = $this->request->post();
        $dapp_type_list = DappTypeModel::getAll($post_data);
        return $this->json(200, 'Success', $dapp_type_list);
    }
    /**
     * 添加
     * @param string $name 名称
     * @param int $is_recommend 是否推荐
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($name = '', $is_recommend = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappTypeValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappTypeModel::isExist(['name' => $name])) {
            return $this->json(400, '该类别名称已存在');
        }
        $post_data = $this->request->post();
        if (DappTypeModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id DAPP浏览器类型ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $dapp_type_info = DappTypeModel::getInfo($id);
        return $this->json(200, 'Success', $dapp_type_info);
    }
    /**
     * 编辑
     * @param string $name 名称
     * @param int $is_recommend 是否推荐
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $name = '', $is_recommend = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappTypeValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappTypeModel::isExist(['name' => $name], $id)) {
            return $this->json(400, '该类别名称已存在');
        }
        $dapp_type_info = DappTypeModel::detail($id, 'id');
        if (empty($dapp_type_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (DappTypeModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id DAPP浏览器类型ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappTypeValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $dapp_type_info = DappTypeModel::detail($id, 'id');
        if (empty($dapp_type_info)) {
            return $this->json(400, '未查到数据');
        }
        if (DappTypeModel::submitDel($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
