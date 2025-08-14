<?php
/**
 * Ethplorer-API
 * https://github.com/EverexIO/Ethplorer/wiki/Ethplorer-API#api-methods
 */
namespace app\common\service;

use think\facade\Cache;

class EthApiService extends BaseService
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
            'key' => 'EK-3wfck-EXTpbdU-umU1Y'
        ];
    }
    /**
     * 获取TOKEN详情
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @return array
     */
    public static function getTokenInfo($chainid = '', $address = '')
    {
        $contents = Cache::get('token:' . $chainid . ':' . $address);
        if (!$contents) {
            if ($chainid == '1') {
                $url = 'https://api.ethplorer.io';
            } elseif ($chainid == '56') {
                $url = 'https://api.binplorer.com';
            } else {
                return [];
            }
            $url .= '/getTokenInfo/' . $address;
            $url .= '?apiKey=' . (new self)->config['key'];
            $contents = @file_get_contents($url);
            if ($contents) {
                $contents = json_decode($contents, true);
                if (!empty($contents['image'])) {
                    if ($chainid == '1') {
                        $contents['image'] = 'https://ethplorer.io' . $contents['image'];
                    } elseif ($chainid == '56') {
                        $contents['image'] = 'https://binplorer.com' . $contents['image'];
                    }
                }
                Cache::set('token:' . $chainid . ':' . $address, $contents, rand(300, 900));
            }
        }
        return $contents;
    }
    /**
     * 获取主币详情
     * @param string $chainid 链ID
     * @return array|null
     */
    public static function getNativeTokenInfo($chainid = '')
    {
        if ($chainid == '1') {
            $chainid = '56';
            $address = '0x2170ed0880ac9a755fd29b2688956bd959f933f8';
        } elseif ($chainid == '56') {
            $chainid = '1';
            $address = '0xB8c77482e45F1F44dE1745F52C74426C631bDD52';
        } else {
            return null;
        }
        return self::getTokenInfo($chainid, $address);
    }
    /**
     * 获取价格
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @return float|int
     */
    public static function getRate($chainid = '', $address = '')
    {
        if ($chainid == '1' || $chainid == '56') {
            if (!$address) {
                if ($chainid == '1') {
                    $chainid = '56';
                    $address = '0x2170ed0880ac9a755fd29b2688956bd959f933f8';
                } elseif ($chainid == '56') {
                    $chainid = '1';
                    $address = '0xB8c77482e45F1F44dE1745F52C74426C631bDD52';
                }
            }
            $token_info = self::getTokenInfo($chainid, $address);
            if ($token_info && $token_info['price'] && $token_info['price']['rate']) {
                return (float)$token_info['price']['rate'];
            }
        } elseif ($chainid == '7777777') {
            if ($address) {
                $contents = @file_get_contents('http://97.74.91.10:3001/price_of?token=' . $address);
                $contents = json_decode($contents, true);
                return (float)$contents['price'];
            } else {
                return 1;
            }
        }
        return 0;
    }
}
