<?php
/**
 * 角色
 */
namespace app\admin\controller;

use app\admin\model\AdminRoleModel;
use app\admin\model\AdminAccessModel;
use app\admin\model\AdminModel;

class Role extends BaseController
{
    /**
     * 获取全部权限
     * @param
     * @return \think\response\Json
     */
    public function access()
    {
        $role_list = AdminAccessModel::getTree();
        return $this->json(200, 'Success', $role_list);
    }
    /**
     * 列表
     * @param int $page 页码
     * @return \think\response\Json
     */
    public function list($page = 1)
    {
        $post_data = $this->request->post();
        $role_list = AdminRoleModel::getList($page, $post_data);
        return $this->json(200, 'Success', $role_list);
    }
    /**
     * 创建
     * @param string $name 角色名
     * @param string $description 描述
     * @param array $access_ids 权限
     * @return \think\response\Json
     */
    public function add($name = '', $description = '', $access_ids = [])
    {
        $validate = $this->validate($this->request->post(), 'AdminRoleValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        if (AdminRoleModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 编辑用详情
     * @param int $id ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $role_info = AdminRoleModel::getInfo($id);
        if ($role_info) {
            return $this->json(200, 'Success', $role_info);
        }
        return $this->json(400, '未查到数据');
    }
    /**
     * 编辑
     * @param int $id ID
     * @param string $name 角色名
     * @param string $description 描述
     * @param array $access_ids 权限
     * @return \think\response\Json
     */
    public function edit($id = 0, $name = '', $description = '', $access_ids = [])
    {
        $validate = $this->validate($this->request->post(), 'AdminRoleValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $field = 'id, name';
        $role_info = AdminRoleModel::detail($id, $field, '', '', 0);
        if (!$role_info) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if ($role_info['name'] == $post_data['name'] && $role_info['description'] == $post_data['description'] && $role_info['access_ids'] == $post_data['access']) {
            return $this->json(400, '未做任何修改');
        }
        if (AdminRoleModel::edit($post_data)) {
            return $this->json(200, '修改成功');
        }
        return $this->json(400, '修改失败');
    }
    /**
     * 删除
     * @param int $id ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'AdminRoleValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (AdminModel::num(['role_id' => $id]) > 0) {
            return $this->json(400, '该角色还有管理员在使用，请先取消后再进行删除');
        }
        if (AdminRoleModel::del($id, 1)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
