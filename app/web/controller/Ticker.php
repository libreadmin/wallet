<?php
/**
 * 行情
 */
namespace app\web\controller;

use app\common\model\SettingModel;
use app\common\service\BinanceService;

class Ticker extends BaseController
{
    /**
     * 列表
     * @param
     * @return \think\response\Json
     */
    public function list()
    {
        $setting_market_info = SettingModel::getItem('market');
        $list = file_get_contents('https://fxhapi.feixiaohao.com/public/v1/ticker?start=0&limit=30&convert=CNY');
        if ($list) {
            $list = json_decode($list, true);
            foreach ($list as &$info) {
                $info['logo_png'] = env('app.host') . '/tu.php?url=' . $info['logo_png'];
            }
        } else {
            $list = [];
        }
        return $this->json(200, 'Success', [
            'ticker' => $list,
            'banner' => $setting_market_info['banner']
        ]);
    }
    /**
     * K线图
     * 获取K线数据
     * @param string $symbol 符号
     * @param string $interval K线间隔，1m，5m，15m，30m，1h，2h，12h，1d，3d，1w，1M
     * @param int $limit 显示数量，默认500，最大1000
     * @param int $startTime 开始时间
     * @return \think\response\Json
     */
    public function kline($symbol = '', $interval = '', $limit = 500, $startTime = 0)
    {
        $kline = BinanceService::getKlines($symbol, $interval, $limit, $startTime);
        return $this->json(200, 'Success', ['kline' => $kline]);
    }
    /**
     * 24小时价格
     * @param string $symbol 象征
     * @return \think\response\Json
     */
    public function get24hr($symbol = '')
    {
        $price = BinanceService::get24hr($symbol);
        $data_24hr = [
            'highPrice' => $price['highPrice'],
            'lowPrice' => $price['lowPrice'],
            'volume' => $price['volume'],
            'quoteVolume' => $price['quoteVolume'],
        ];
        return $this->json(200, 'Success', ['24hr' => $data_24hr]);
    }
}
