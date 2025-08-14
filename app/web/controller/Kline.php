<?php
/**
 * K线
 */
namespace app\web\controller;

use app\web\model\SwapPairModel;
use app\web\model\KlineModel;
use app\web\model\SettingModel;
use app\web\service\EthService;
use think\facade\Cache;

class Kline extends BaseController
{
    /**
     * 列表
     * @param
     * @return \think\response\Json
     */
    public function list()
    {
        $kline_price_data = Cache::get('kline_price_data', []);
        if (!$kline_price_data) {
            $kline_pair_data = Cache::get('kline_pair_data', []);
            if (!$kline_pair_data) {
                $pair_list = SwapPairModel::getAll();
                foreach ($pair_list as $pair_info) {
                    $token_info = EthService::getInfoByAddress($pair_info['chainid'], $pair_info['token0']);
                    $kline_pair_data[] = [
                        'id' => $pair_info['id'],
                        'chainid' => $pair_info['chainid'],
                        'pair_address' => $pair_info['address'],
                        'address' => $pair_info['token0'],
                        'name' => $token_info['name'],
                        'symbol' => $token_info['symbol'],
                        'image' => $token_info['image']
                    ];
                }
                Cache::set('kline_pair_data', $kline_pair_data, time() + 3600 * 24);
            }
            $currency_setting_info = SettingModel::getItem('currency');
            $currency_cny = $currency_setting_info['cny'] ?? 0;
            foreach ($kline_pair_data as $kline_pair_info) {
                $price_usd = KlineModel::getPrice($kline_pair_info['id']);
                $price_usd_24_old = KlineModel::getPrice($kline_pair_info['id'], time() - 3600 * 24);
                $kline_price_data[] = [
                    'swap_pair_id' => $kline_pair_info['id'],
                    'name' => $kline_pair_info['name'],
                    'symbol' => $kline_pair_info['symbol'],
                    'image' => $kline_pair_info['image'],
                    'price_usd' => $price_usd,
                    'price_cny' => $price_usd * $currency_cny,
                    'percent_change_24h' => round(($price_usd - $price_usd_24_old) / $price_usd_24_old, 4)
                ];
            }
            Cache::set('kline_price_data', $kline_price_data, time() + 60);
        }
        $setting_market_info = SettingModel::getItem('market');
        return $this->json(200, 'Success', [
            'market' => $kline_price_data,
            'banner' => $setting_market_info['banner']
        ]);
    }
    /**
     * 获取K线数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @param string $interval 间隔，1m、5m、15m、30m、1h、1d、1w
     * @param int $timestamp 开始时间戳
     * @return \think\response\Json
     */
    public function getData2($swap_pair_id = 0, $interval = '', $timestamp = 0)
    {
        switch ($interval) {
            case '1':
                $interval = '1m';
                $name = '60';
                break;
            case '2':
                $interval = '3m';
                $name = '180';
                break;
            case '3':
                $interval = '5m';
                $name = '300';
                break;
            case '4':
                $interval = '15m';
                $name = '900';
                break;
            case '5':
                $interval = '30m';
                $name = '1800';
                break;
            case '6':
                $interval = '1h';
                $name = '3600';
                break;
            case '7':
                $interval = '2h';
                $name = '7200';
                break;
            case '8':
                $interval = '4h';
                $name = '14400';
                break;
            case '9':
                $interval = '6h';
                $name = '21600';
                break;
            case '10':
                $interval = '12h';
                $name = '43200';
                break;
            case '11':
                $interval = '1d';
                $name = '86400';
                break;
            default:
                $interval = '1m';
                $name = '60';
        }
//        $path = ROOT_PATH();
//        $json = @file_get_contents($path . 'kline_data_' . $name . '_seconds.js');
//        if ($json) {
//            $json = json_decode($json, true);
//        } else {
//            $json = [];
//        }
        $swap_pair_id = 1;
        if ($timestamp) {
            $kline_list = KlineModel::getKline($swap_pair_id, $interval, $timestamp);
        } else {
            $kline_list = KlineModel::getNewList($swap_pair_id, $interval);
        }
        $kline_item = [];
        foreach ($kline_list as $kline_info) {
            $kline_item[] = [
                (int)($kline_info['timestamp'] . '000'),
                (float)$kline_info['open'],
                (float)$kline_info['high'],
                (float)$kline_info['low'],
                (float)$kline_info['close'],
                (float)$kline_info['volume']
            ];
        }
//        $kline_data = array_merge($json, $kline_item);
        $kline_data = $kline_item;
        $kline_new_data = [];
        foreach ($kline_data as $Kline_info) {
            $kline_new_data[$Kline_info[0]] = $Kline_info;
        }
        $kline_data = array_values($kline_new_data);

        $result['des'] = "";
        $result['isSuc'] = true;
        $result['datas']['USDCNY'] = 6.8;
        $result['datas']['contractUnit'] = "BSC";
        $result['datas']['data'] = $kline_data;
        $result['marketName'] = "Pancakeswap";
        $result['moneyType'] = "cny";
        $result['symbol'] = "SYMBOL";
        $result['url'] = "https://pancakeswap.finance";

        return $this->json(200, 'Success', $result);
    }
    /**
     * 获取K线数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @param string $interval 间隔，1m、3m、5m、15m、30m、1h、2h、4h、6h、12h、1d、1w、1M
     * @param int $timestamp 开始时间戳
     * @return \think\response\Json
     */
    public function getData($swap_pair_id = 0, $interval = '', $timestamp = 0)
    {
        if ($timestamp) {
            $kline_list = KlineModel::getKline($swap_pair_id, $interval, $timestamp);
        } else {
            $kline_list = KlineModel::getNewList($swap_pair_id, $interval);
        }
        return $this->json(200, 'Success', ['kline' => $kline_list]);
    }
    /**
     * 获取24小时数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @return \think\response\Json
     */
    public function get24h($swap_pair_id = 0)
    {
        $swap_pair_id = 1;
        $hour24_info = KlineModel::get24Hour($swap_pair_id);
        return $this->json(200, 'Success', $hour24_info);
    }
    /**
     * 获取价格
     * @param int $swap_pair_id SWAP PAIR ID
     * @return \think\response\Json
     */
    public function getPrice($swap_pair_id = 0)
    {
        $swap_pair_id = 1;
        $price_usd = KlineModel::getPrice($swap_pair_id);
        $currency_setting_info = SettingModel::getItem('currency');
        $cny_rate =  $currency_setting_info['cny'] ?? 0;
        $price_cny = formatAmount(bcmul($price_usd, $cny_rate, 20), 8);
        $price_usd = formatAmount($price_usd, 8);
        return $this->json(200, 'Success', [
            'price_usd' => (float)$price_usd,
            'price_cny' => (float)$price_cny
        ]);
    }
}
