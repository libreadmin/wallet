<?php
/**
 * K线模型
 */
namespace app\common\model;

class KlineModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'kline';
    /**
     * 根据间隔获取应该属于哪个时间戳
     * @param string $interval 间隔，1m、3m、5m、15m、30m、1h、2h、4h、6h、12h、1d、1w、1M
     * @param int $timestamp 时间戳
     * @param int $period 周期，0为该时间戳，负数为向前减，正数为向后加
     * @return int
     */
    public static function getFormatTime($interval = '', $timestamp = 0, $period = 0)
    {
        $time = 0;
        switch ($interval) {
            case '1m':
                $time = strtotime(date('Y-m-d H:i', $timestamp));
                if ($period > 0) {
                    $time = $time + 60;
                } elseif ($period < 0) {
                    $time = $time - 60;
                }
                break;
            case '3m':
                $m = (int)date('i', $timestamp);
                for ($i = 60; $i >= 0; $i = $i - 3) {
                    if ($m >= $i) {
                        $time = strtotime(date('Y-m-d H', $timestamp) . ':' . $i);
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 3;
                } elseif ($period < 0) {
                    $time = $time - 60 * 3;
                }
                break;
            case '5m':
                $m = (int)date('i', $timestamp);
                for ($i = 60; $i >= 0; $i = $i - 5) {
                    if ($m >= $i) {
                        $time = strtotime(date('Y-m-d H', $timestamp) . ':' . $i);
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 5;
                } elseif ($period < 0) {
                    $time = $time - 60 * 5;
                }
                break;
            case '15m':
                $m = (int)date('i', $timestamp);
                for ($i = 60; $i >= 0; $i = $i - 15) {
                    if ($m >= $i) {
                        $time = strtotime(date('Y-m-d H', $timestamp) . ':' . $i);
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 15;
                } elseif ($period < 0) {
                    $time = $time - 60 * 15;
                }
                break;
            case '30m':
                $m = (int)date('i', $timestamp);
                for ($i = 60; $i >= 0; $i = $i - 30) {
                    if ($m >= $i) {
                        $time = strtotime(date('Y-m-d H', $timestamp) . ':' . $i);
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 30;
                } elseif ($period < 0) {
                    $time = $time - 60 * 30;
                }
                break;
            case '1h':
                $time = strtotime(date('Y-m-d H:00', $timestamp));
                if ($period > 0) {
                    $time = $time + 60 * 60;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60;
                }
                break;
            case '2h':
                $m = (int)date('G', $timestamp);
                for ($i = 24; $i >= 0; $i = $i - 2) {
                    if ($m >= $i) {
                        $time = strtotime(date('Y-m-d', $timestamp) . ' ' . $i . ':' . '00');
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 60 * 2;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 2;
                }
                break;
            case '4h':
                $h = (int)date('G', $timestamp);
                for ($i = 24; $i >= 0; $i = $i - 4) {
                    if ($h >= $i) {
                        $time = strtotime(date('Y-m-d', $timestamp) . ' ' . $i . ':' . '00');
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 60 * 4;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 4;
                }
                break;
            case '6h':
                $h = (int)date('G', $timestamp);
                for ($i = 24; $i >= 0; $i = $i - 6) {
                    if ($h >= $i) {
                        $time = strtotime(date('Y-m-d', $timestamp) . ' ' . $i . ':' . '00');
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 60 * 6;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 6;
                }
                break;
            case '12h':
                $h = (int)date('G', $timestamp);
                for ($i = 24; $i >= 0; $i = $i - 12) {
                    if ($h >= $i) {
                        $time = strtotime(date('Y-m-d', $timestamp) . ' ' . $i . ':' . '00');
                        break;
                    }
                }
                if ($period > 0) {
                    $time = $time + 60 * 60 * 12;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 12;
                }
                break;
            case '1d':
                $time = strtotime(date('Y-m-d', $timestamp));
                if ($period > 0) {
                    $time = $time + 60 * 60 * 24;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 24;
                }
                break;
            case '1w':
                $time = strtotime('this week Monday', $timestamp);
                if ($period > 0) {
                    $time = $time + 60 * 60 * 24 * 7;
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 24 * 7;
                }
                break;
            case '1M':
                $time = strtotime(date('Y-m', $timestamp));
                if ($period > 0) {
                    $time = $time + 60 * 60 * 24 * date('t', $time);
                } elseif ($period < 0) {
                    $time = $time - 60 * 60 * 24 * date('t', $time);
                }
                break;
        }
        return $time;
    }
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'swap_pair_id' => $data['swap_pair_id'] ?? 0,
            'swap_id' => $data['swap_id'] ?? 0,
            'chainid' => $data['chainid'] ?? '',
            'pair_address' => $data['pair_address'] ?? '',
            'interval' => $data['interval'] ?? '',
            'high' => $data['high'] ?? '',
            'low' => $data['low'] ?? '',
            'open' => $data['open'] ?? '',
            'close' => $data['close'] ?? '',
            'volume' => $data['volume'] ?? '',
            'amount' => $data['amount'] ?? '',
            'timestamp' => $data['timestamp'] ?? ''
        ];
        if (!empty($data['id'])) {
            $save_data['id'] = $data['id'];
        }
        return $save_data;
    }
    /**
     * 获取where
     * @param array $data 数据
     * @return array
     */
    protected static function setWhere($data = [])
    {
        $where = [];
        if (!empty($data['id'])) {
            $where[] = ['id', '=', $data['id']];
        }
        if (!empty($data['swap_pair_id'])) {
            $where[] = ['swap_pair_id', '=', $data['swap_pair_id']];
        }
        if (!empty($data['swap_id'])) {
            $where[] = ['swap_id', '=', $data['swap_id']];
        }
        if (!empty($data['chainid'])) {
            $where[] = ['chainid', '=', $data['chainid']];
        }
        if (!empty($data['pair_address'])) {
            $where[] = ['pair_address', '=', $data['pair_address']];
        }
        if (!empty($data['interval'])) {
            $where[] = ['interval', '=', $data['interval']];
        }
        if (!empty($data['timestamp'])) {
            $where[] = ['timestamp', '=', $data['timestamp']];
        }
        if (!empty($data['timestamp_start'])) {
            $where[] = ['timestamp', '>=', $data['timestamp_start']];
        }
        if (!empty($data['timestamp_end'])) {
            $where[] = ['timestamp', '<=', $data['timestamp_end']];
        }
        return $where;
    }
    /**
     * 获取order
     * @param string $sort 排序条件
     * @return array
     */
    protected static function setOrder($sort = '')
    {
        $sort = explode(',', $sort);
        $order = [];
        if (!empty($sort) && is_array($sort)) {
            foreach ($sort as $value) {
                switch ($value) {
                    case 'id_desc':
                        $order['id'] = 'desc';
                        break;
                    case 'id_asc':
                        $order['id'] = 'asc';
                        break;
                    case 'timestamp_desc':
                        $order['timestamp'] = 'desc';
                        break;
                    case 'timestamp_asc':
                        $order['timestamp'] = 'asc';
                        break;
                }
            }
        }
        if (empty($order)) {
            $order['id'] = 'desc';
        }
        return $order;
    }
}
