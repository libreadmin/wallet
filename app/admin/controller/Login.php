<?php
/**
 * 登录
 */
namespace app\admin\controller;

use app\common\service\JwtService;
use app\admin\model\AdminModel;
use app\admin\model\AdminRoleModel;
use app\admin\model\AdminAccessModel;
use think\facade\Cache;

class Login extends BaseController
{
    /**
     * 使用密码登录
     * @param string $username 用户名
     * @param string $pwd 密码
     * @return \think\response\Json
     */
    public function pwd($username = '', $pwd = '')
    {
        $validate = $this->validate($this->request->post(), 'LoginValidate.pwd');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $admin_info = AdminModel::getByUsername($username);
        if (!$admin_info || $admin_info['password'] != AdminModel::makePwd($pwd)) {
            return $this->json(400, '密码不正确');
        }
        if ($admin_info['status']['value'] != 1) {
            return $this->json(400, '账号已经被禁用');
        }
        $token = JwtService::makeToken(['admin_id' => $admin_info['id']]);
        return $this->json(200, 'Success', [
            'token' => $token
        ]);
    }
    /**
     * 详情
     * @param
     * @return \think\response\Json
     */
    public function info()
    {
        $role_info = AdminRoleModel::detail($this->request->admin['role_id'], '', '', '', 0);
        if ($this->request->admin['is_super'] == '1') {
            $router = '*';
            $access_list = AdminAccessModel::getAll();
            $button = array_values(array_filter(array_column($access_list, 'button_name')));
        } else {
            $access_list = AdminAccessModel::getByIds($role_info['access_ids']);
            $router = array_values(array_filter(array_column($access_list, 'router_name')));
            $button = array_values(array_filter(array_column($access_list, 'button_name')));
        }
        return $this->json(200, 'Success', [
            'avatar' => $this->request->admin['avatar'] ?? '',
            'name' => $this->request->admin['name'] ?? '',
            'introduction' => $this->request->admin['username'] ?? '',
            'roles' => $router,
            'buttons' => $button
        ]);
    }
    /**
     * 退出登录
     * @param
     * @return \think\response\Json
     */
    public function logout()
    {
        $token = $this->request->header('authorization');
        Cache::set('out_token:' . md5($token), '1', 3600 * 24 * 10);
        return $this->json(200, '成功退出登录');
    }
}
