<?php
/**
 * IM
 * 自建，使用raingad-IM
 * https://gitee.com/raingad/im-instant-chat
 */
namespace app\common\service;

use think\facade\Cache;

class ImService extends BaseService
{
    /**
     * 配置
     * @var array
     */
    private array $config;
    /**
     * 构造方法
     * @param
     * @return void
     */
    public function __construct()
    {
        $this->config = [
            'url' => 'https://walletim.ftdao.com',
            'key' => '720FA16485B5AE9',
            'secret' => '5FFE8BED85511E8248AC9817D15B0D14'
        ];
    }
    /**
     * 注册账号
     * @param string $account 账号
     * @param string $realname 姓名
     * @param string $avatar 头像
     * @return array|bool
     */
    public static function bindUser($account = '', $realname = '', $avatar = '')
    {
        $url = self::getUrl('/common/pub/bind', [
            'time' => time(),
            'account' => $account,
            'password' => '123456',
            'avatar' => $avatar,
            'realname' => $realname,
        ]);
        $result = self::httpGet($url);
        if ($result && $result['code'] == '0') {
            return $result['data'];
        }
        return false;
    }
    /**
     * 解绑账号
     * @param string $account 账号
     * @return bool
     */
    public static function unbindUser($account = '')
    {
        $url = self::getUrl('/common/pub/unbind', [
            'time' => time(),
            'account' => $account
        ]);
        $result = self::httpGet($url);
        if ($result && $result['code'] == '0') {
            return true;
        }
        return false;
    }
    /**
     * 同步账号信息
     * @param string $account 账号
     * @param array $data 同步数据
     * @return bool
     */
    public static function syncUser($account = '', $data = [])
    {
        $param = [
            'time' => time(),
            'account' => $account
        ];
        if (isset($data['nickname'])) {
            $param['realname'] = $data['nickname'];
        }
        if (isset($data['avatar'])) {
            $param['avatar'] = $data['avatar'];
        }
        if (empty($param)) {
            return false;
        }
        $url = self::getUrl('/common/pub/updateInfo', $param);
        $result = self::httpGet($url);
        if ($result) {
            return true;
        }
        return false;
    }
    /**
     * 拼接URL
     * @param string $path 接口路径，以斜线/开头
     * @param array $params 要签名的数据
     * @return string
     */
    public static function getUrl($path = '', $params = [])
    {
        ksort($params);
        $str = '';
        foreach ($params as $k => $v) {
            $str .= $k . '=' . $v . '&';
        }
        if (empty($str)) {
            return '';
        }
        $config = (new self)->config;
        $str .= 'key=' . strtolower($config['key']);
        $str .= '&secret=' . strtolower($config['secret']);
 //       $str .= '&sign=' . md5($str . strtolower($config['secret']));
        return $config['url'] . $path . '?' . $str;
    }
    /**
     * GET提交
     * @param string $url 地址
     * @return array|null
     */
    public static function httpGet($url = '')
    {
        $result = @file_get_contents($url);
        if ($result) {
            $result = json_decode($result, true);
        }
        return $result;
    }
}
