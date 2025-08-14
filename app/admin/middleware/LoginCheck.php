<?php
/**
 * 登录校验
 */
namespace app\admin\middleware;

use app\common\service\JwtService;
use app\admin\model\AdminModel;

class LoginCheck
{
    /**
     * 处理请求
     * @param \think\Request $request
     * @param \Closure $next
     * @return \think\Request|\think\response\Json
     */
    public function handle($request, \Closure $next)
    {
        $rule = [
            'login/pwd'
        ];
        $path = $request->pathinfo();
        $path = rtrim($path, '/');
        $token = $request->header('authorization');
        if (empty($token)) {
            if (!in_array($path, $rule)) {
                return json(['code' => 900, 'msg' => '请登录', 'data' => null]);
            }
        } else {
            $info = JwtService::checkToken($token);
            if (!empty($info)) {
                $admin_info = AdminModel::detail($info['admin_id']);
                if ($admin_info) {
                    if ($admin_info['status']['value'] != '1') {
                        return json(['code' => 900, 'msg' => '账号已经被禁用', 'data' => null]);
                    }
                    $request->admin = $admin_info->toArray();
                }
            }
            if (!in_array($path, $rule) && empty($request->admin)) {
                return json(['code' => 900, 'msg' => '请登录', 'data' => null]);
            }
        }
        return $next($request);
    }
}
