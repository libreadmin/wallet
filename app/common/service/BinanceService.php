<?php
/**
 * Binance API
 * https://binance-docs.github.io/apidocs
 */
namespace app\common\service;

use think\facade\Log;

class BinanceService extends BaseService
{
    /**
     * 获取K线数据
     * @param string $symbol 符号
     * @param string $interval K线间隔，1m，5m，15m，30m，1h，2h，12h，1d，3d，1w，1M
     * @param int $limit 显示数量，默认500，最大1000
     * @param int $startTime 开始时间
     * @return array|null
     */
    public static function getKlines($symbol = '', $interval = '', $limit = '', $startTime = '')
    {
        $url = 'https://data-api.binance.vision/api/v3/klines';
        $url .= '?symbol=' . $symbol . 'USDT';
        $url .= '&interval='. $interval;
        $url .= '&limit='. $limit;
        $url .= $startTime ? '&startTime=' . $startTime : '';
        $result = self::curlGet($url);
        if ($result) {
            return $result;
        }
        return null;
    }
    /**
     * 获取24小时数据
     * @param string $symbol 符号
     * @return array|null
     */
    public static function get24hr($symbol = '')
    {
        $url = 'https://data-api.binance.vision/api/v3/ticker/24hr';
        $url .= '?symbol=' . $symbol . 'USDT';
        $result = self::curlGet($url);
        if ($result) {
            return $result;
        }
        return null;
    }
    /**
     * Get访问
     * @param string $url
     * @return bool|array
     */
    public static function curlGet($url = '')
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        $headers = [];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            Log::error('Binance:' . curl_error($ch));
            return false;
        }
        curl_close($ch);
        return json_decode($result, true);
    }
}
