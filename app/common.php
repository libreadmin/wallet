<?php
// 应用公共文件

/**
 * 生成随机编码
 * @param string $code 随机码
 * @return string
 */
function makeRandCode($code = '')
{
    $code = $code ?: 'ABCDEFGHJKLMNPQRSTUVWXY';
    $rand = $code[rand(0, strlen($code))] . strtoupper(dechex(date('m'))) . date('d') . substr(time(), -5) . substr(microtime(), 2, 5) . sprintf('%02d', rand(0, 99));
    $rand = md5($rand, true);
    $code = '0123456789' . $code;
    $new_code = '';
    for ($i = 0; $i < 8; $i++) {
        $ascii = ord($rand[$i]);
        $new_code .= $code[($ascii ^ ord($rand[$i + 8])) - $ascii & 0x1F ];
    }
    return $new_code;
}
/**
 * 多维数组合并
 * @param array $array1 数组1
 * @param array $array2 数组2
 * @return array
 */
function array_merge_multiple($array1, $array2)
{
    $merge = $array1 + $array2;
    $data = [];
    foreach ($merge as $key => $val) {
        if (isset($array1[$key]) && is_array($array1[$key]) && isset($array2[$key]) && is_array($array2[$key])) {
            $data[$key] = array_merge_multiple($array1[$key], $array2[$key]);
        } else {
            $data[$key] = $array2[$key] ?? $array1[$key];
        }
    }
    return $data;
}
/**
 * 去掉小数结尾多余0，并且禁止科学计数法
 * @param float $amount 数
 * @param int $decimals 保留位数
 * @return string
 */
function formatAmount($amount = '', $decimals = 20)
{
    $NumberService = new \app\common\service\NumberService;
    $amount = $NumberService->compute($amount, $decimals);
    return (string)$amount;
    // $amount = number_format($amount, 10, '.', '');
    // if ((int)$amount !== (float)$amount) {
    //     $amount = rtrim($amount, '0');
    //     $amount = rtrim($amount, '.');
    // }
    // return (string)$amount;
}
/**
 * 格式化时间
 * @param string $date 日期
 * @param int $is_display_time 是否需要显示时间，0否，1是
 * @return string
 */
function formatTime($date = '', $is_display_time = 0)
{
    $time = strtotime($date);
    $diff_time = time() - $time;
    if ($diff_time < 60) {
        return '刚刚';
    } elseif ($diff_time < 3600) {
        return round($diff_time / 60) . '分钟前';
    } elseif ($diff_time < 3600 * 24) {
        return round($diff_time / 3600) . '小时前';
    } elseif ($diff_time < 3600 * 24 * 3) {
        return round($diff_time / 3600 / 24) . '天前';
    }
    if ($is_display_time) {
        return date('Y年m月d日 H:i', $time);
    }
    return date('Y年m月d日', $time);
}
