<?php
/**
 * 管理员
 */
namespace app\admin\controller;

use app\admin\model\AdminModel;
use app\admin\model\AdminRoleModel;

class Admin extends BaseController
{
    /**
     * 修改自己密码
     * @param string $password 新密码
     * @return \think\response\Json
     */
    public function my_pwd($password = '')
    {
        $validate = $this->validate($this->request->post(), 'AdminValidate.my_pwd');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $password = AdminModel::makePwd($password);
        if ($this->request->admin['password'] == $password) {
            return $this->json(400, '密码未做修改');
        }
        if (AdminModel::updatePaswowrd($this->request->admin['id'], $password)) {
            return $this->json(200, 'Success');
        }
        return $this->json(400, '保存失败');
    }
    /**
     * 列表
     * @param int $page 页码
     * @param string $status 状态，1启用，0停用
     * @param string $username 用户名
     * @param string $name 姓名
     * @return \think\response\Json
     */
    public function list($page = 1, $status = '', $username = '', $name = '')
    {
        $post_data = $this->request->post();
        $admin_list = AdminModel::getList($page, $post_data);
        return $this->json(200, 'Success', $admin_list);
    }
    /**
     * 获取保存所需基本信息
     * @param int $id ID
     * @return \think\response\Json
     */
    public function save_base($id = '')
    {
        $role_list =  AdminRoleModel::getAll();
        $data = [
            'role' => $role_list
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 创建
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $name 姓名
     * @return \think\response\Json
     */
    public function add($username = '', $password = '', $name = '')
    {
        $validate = $this->validate($this->request->post(), 'AdminValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        $post_data['password'] = AdminModel::makePwd($post_data['password']);
        if (AdminModel::add($post_data)) {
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
        $admin_info = AdminModel::getInfo($id);
        if ($admin_info) {
            return $this->json(200, 'Success', $admin_info);
        }
        return $this->json(400, '未查到数据');
    }
    /**
     * 编辑
     * @param int $id ID
     * @param string $username 用户名
     * @param string $name 姓名
     * @return \think\response\Json
     */
    public function edit($id = 0, $username = '', $name = '')
    {
        $validate = $this->validate($this->request->post(), 'AdminValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $field = 'id, username, is_super';
        $admin_info = AdminModel::detail($id, $field);
        if (!$admin_info) {
            return $this->json(400, '未查到该用户');
        }
        if ($admin_info['is_super'] == '1') {
            return $this->json(400, '不能对超级管理员进行编辑');
        }
        $post_data = $this->request->post();
        if ($admin_info['username'] == $post_data['username'] && $admin_info['name'] == $post_data['name']) {
            return $this->json(400, '未做任何修改');
        }
        if (AdminModel::edit($post_data)) {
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
        $validate = $this->validate($this->request->post(), 'AdminValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $field = 'id, username, is_super';
        $admin_info = AdminModel::detail($id, $field);
        if (!$admin_info) {
            return $this->json(400, '未查到该用户');
        }
        if ($admin_info['is_super'] == '1') {
            return $this->json(400, '不能对超级管理员进行删除操作');
        }
        if (AdminModel::del(['id' => $id, 'is_super' => 0])) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
    /**
     * 状态
     * @param int $id ID
     * @param int $status 状态，0未开启，1已开启
     * @return \think\response\Json
     */
    public function status($id = 0, $status = 0)
    {
        $validate = $this->validate($this->request->post(), 'AdminValidate.status');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $field = 'id, username, is_super';
        $admin_info = AdminModel::detail($id, $field);
        if (!$admin_info) {
            return $this->json(400, '未查到该用户');
        }
        if ($admin_info['is_super'] == '1') {
            return $this->json(400, '不能对超级管理员进行启用操作');
        }
        if (AdminModel::status($id, $status)) {
            return $this->json(200, 'Success');
        }
        return $this->json(400, '启用失败');
    }
    /**
     * 修改密码
     * @param int $id ID
     * @param string $password 新密码
     * @return \think\response\Json
     */
    public function pwd($id = 0, $password = '')
    {
        $validate = $this->validate($this->request->post(), 'AdminValidate.pwd');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $field = 'id, username, password, is_super';
        $admin_info = AdminModel::detail($id, $field);
        if (!$admin_info) {
            return $this->json(400, '未查到该用户');
        }
        if ($admin_info['is_super'] == '1') {
            return $this->json(400, '不能对超级管理员进行修改密码');
        }
        $password = AdminModel::makePwd($password);
        if ($admin_info['password'] == $password) {
            return $this->json(400, '密码未做修改');
        }
        if (AdminModel::updatePaswowrd($id, $password)) {
            return $this->json(200, 'Success');
        }
        return $this->json(400, '密码修改失败');
    }
}
