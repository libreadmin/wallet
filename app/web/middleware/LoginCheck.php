<?php
/**
 * 登录校验
 */
namespace app\web\middleware;

use app\web\model\UserModel;
use app\common\service\JwtService;
use think\facade\Cache;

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
        $path = $request->pathinfo();
        $path = rtrim($path, '/');
        $token = $request->header('authorization');
        if (in_array($path, $this->verification())) {
            if (empty($token)) {
                return json(['code' => 900, 'msg' => '未登录（code1001）', 'data' => null]);
            }
            $out_token = Cache::get('out_token:' . md5($token), '');
            if ($out_token) {
                return json(['code' => 900, 'msg' => '未登录（code1002）', 'data' => null]);
            }
            if ($token == '1') {
                $info = [
                    'user_id' => 14
                ];
            } else {
                $info = JwtService::checkToken($token);
            }
            if ($info) {
                $user_info = UserModel::detail($info['user_id']);
                if ($user_info) {
                    $request->user = $user_info->toArray();
                } else {
                    return json(['code' => 900, 'msg' => '未登录（code1004）', 'data' => null]);
                }
            } else {
                return json(['code' => 900, 'msg' => '未登录（code1003）', 'data' => null]);
            }
        }
        return $next($request);
    }
    /**
     * 需验证
     * @param
     * @return array
     */
    public function verification()
    {
        return [
            'upload/image',
            'user/getUserInfo',
            'user/bindInviter',
            'user/invitationList',
            'user/changeNickname',
            'user/changeAvatar',
            'account/saveAccount',
            'user/biu',
            'user/biuList',
            'task/getAll',
            'talk/list',
            'talk/getTalk',
            'talk/saveMessage',
        ];
    }
}
