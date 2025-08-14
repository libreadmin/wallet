<?php
/**
 * K线模型
 */
namespace app\web\model;

use app\common\model\KlineModel as CommonKlineModel;

class KlineModel extends CommonKlineModel
{
    /**
     * 获取最新的一条K线数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @param string $interval 间隔，1m、3m、5m、15m、30m、1h、2h、4h、6h、12h、1d、1w、1M
     * @return array
     */
    public static function getNewOne($swap_pair_id = 0, $interval = '')
    {
        $kline_info = self::detail(['swap_pair_id' => $swap_pair_id, 'interval' => $interval], 'interval, high, low, open, close, volume, amount, timestamp', '', 'timestamp_desc');
        if ($kline_info) {
            $kline_info = $kline_info->toArray();
        }
        return $kline_info;
    }
    /**
     * 获取最新K线数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @param string $interval 间隔，1m、3m、5m、15m、30m、1h、2h、4h、6h、12h、1d、1w、1M
     * @return array
     */
    public static function getNewList($swap_pair_id = 0, $interval = '')
    {
        $rows = 1000;
        $kline_list = self::list($rows, 0, ['swap_pair_id' => $swap_pair_id, 'interval' => $interval], 'timestamp_desc', 'interval, high, low, open, close, volume, amount, timestamp');
        $kline_list = $kline_list->toArray();
        krsort($kline_list);
        return array_values($kline_list);
    }
    /**
     * 根据时间戳获取之后的K线数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @param string $interval 间隔，1m、3m、5m、15m、30m、1h、2h、4h、6h、12h、1d、1w、1M
     * @param int $timestamp 开始时间戳
     * @return array
     */
    public static function getKline($swap_pair_id = 0, $interval = '', $timestamp = 0)
    {
        $rows = 1000;
        $kline_list = self::list($rows, 0, ['swap_pair_id' => $swap_pair_id, 'interval' => $interval, 'timestamp_start' => $timestamp], 'timestamp_asc', 'interval, high, low, open, close, volume, amount, timestamp');
        return $kline_list->toArray();
    }
    /**
     * 获取最新24小时数据
     * @param int $swap_pair_id SWAP PAIR ID
     * @return array
     */
    public static function get24Hour($swap_pair_id = 0)
    {
        $start_time = time() - 3600 * 24;
        $interval = '1m';
        $kline_list = self::list(0, 0, ['swap_pair_id' => $swap_pair_id, 'interval' => $interval, 'timestamp_start' => $start_time], 'timestamp_asc', 'high, low, open, close, volume, amount');
        if ($kline_list->count() > 0) {
            $kline_list = $kline_list->toArray();
            $high = count($kline_list) > 0 ? max(array_column($kline_list, 'high')) : 0;
            $low = count($kline_list) > 0 ? min(array_column($kline_list, 'low')) : 0;
            $volume = formatAmount(array_sum(array_column($kline_list, 'volume')), 4);
            $amount = formatAmount(array_sum(array_column($kline_list, 'amount')), 4);
            $price = formatAmount($kline_list[count($kline_list) - 1]['close'] ?? 0, 4);
        } else {
            $kline_new_info = self::getNewOne($swap_pair_id, $interval);
            $high = $kline_new_info['close'];
            $low = $kline_new_info['close'];
            $volume = 0;
            $amount = 0;
            $price = formatAmount($kline_new_info['close'], 4);
        }
        return compact('price', 'high', 'low', 'volume', 'amount');
    }
    /**
     * 获取价格
     * @param int $swap_pair_id SWAP PAIR ID
     * @param int $timestamp 最接近的时间戳
     * @return int
     */
    public static function getPrice($swap_pair_id = 0, $timestamp = 0)
    {
        $interval = '1m';
        $kline_info = self::detail(['swap_pair_id' => $swap_pair_id, 'interval' => $interval, 'timestamp_end' => $timestamp], 'close', '', 'timestamp_desc');
        return $kline_info ? $kline_info['close'] : 0;
    }
}
