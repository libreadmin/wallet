<?php
/**
 * 访问权限
 */
namespace app\admin\middleware;

use app\common\model\AdminModel;
use app\common\model\AdminRoleModel;
use app\common\model\AdminAccessModel;

class AccessAllow
{
    /**
     * 处理请求
     * @param \think\Request $request
     * @param \Closure $next
     * @return request|\think\response\Json|\think\response\Redirect
     */
    public function handle($request, \Closure $next)
    {
        $path = $request->pathinfo();
        $path = rtrim($path, '/');
        if (substr($path, -6) == '/index') {
            $path = substr($path, 0, -6);
        }
        $allow = [
            'login',
            'login/pwd',
            'login/logout',
            'login/info',
            'home',
            'home/show',
            'home/editor',
            'clear/run',
            'upload/image',
            'upload/file',
            'admin/my_pwd',
            'error'
        ];
        if (!in_array($path, $allow)) {
            if ($request->admin['is_super'] != '1') {
                $role_info = AdminRoleModel::detail($request->admin['role_id'], '', '', '', 0);
                $access_list = AdminAccessModel::getByIds($role_info['access_ids']);
                $action_list = array_filter(array_column($access_list, 'url'));
                $action_list = explode(',', implode(',', $action_list));
                if (!in_array($path, $action_list)) {
                    return json(['code' => '400', 'message' => '您的权限不足，无法操作', 'data' => null]);
                }
            }
        }
        return $next($request);
    }
}
