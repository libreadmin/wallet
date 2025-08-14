<?php
/**
 * JWT
 * https://github.com/firebase/php-jwt
 */
namespace app\common\service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService extends BaseService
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
            'key' => 'jwt202309*token159357*_*258',
            'iss' => '',
            'aud' => '',
            'exp' => 3600 * 24 * 365 * 10
        ];
    }
    /**
     * 生成token
     * @param array $data 存储数据
     * @return string
     */
    public static function makeToken(array $data = [])
    {
        $config = (new self)->config;
        $payload = [
            'iss' => $config['iss'],
            'aud' => $config['aud'],
            'iat' => time(),
            'nbf' => time(),
            'exp' => time() + $config['exp'],
            'data' => $data
        ];
        return JWT::encode($payload, $config['key'], 'HS256');
    }
    /**
     * 校验token
     * @param string $token 用户TOKEN
     * @return array|bool
     */
    public static function checkToken(string $token = '')
    {
        try {
            $config = (new self)->config;
            JWT::$leeway = 60;
            $key = new Key($config['key'], 'HS256');
            $decoded = JWT::decode($token, $key);
            $payload = json_decode(json_encode($decoded), true);
            return $payload['data'];
        } catch (\Exception $e) {
            return false;
        }
    }
}
