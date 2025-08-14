<?php

namespace app\common\service;

class NumberService extends BaseService
{
    public function compute($number, $decimals = 20)
    {
        if (stripos($number, 'e') !== false) {
            /* 判断是否为科学计数法,是的话转换为数字 */
            $number = $this->convert_scientific_number_to_normal($number);
        }
        /* 点第一次出现位置 */
        $dotNum = strpos($number, '.');
        /* 分割为数组 */
        $number_arr = str_split($number);
        /* 整数直接返回清除前面多余0的数字 */
        if ($dotNum === false) {
            return join($this->clearStartZero($number_arr, count($number_arr)));
        }
        /* 获取最后一个非0元素的值和key */
        $kv = $this->getZeroKey($number_arr);
        $key = $kv['key'];
        /* 全都是0返回0 */
        if ($key <= 0) {
            return 0;
        }
        /* 是否进一 */
        $further = false;

        /* 如果超出位数责按最大小数点位数来 */
        if (count($number_arr) > $dotNum + $decimals) {
            $key = $dotNum + $decimals;
            /* 如果长度超过并且超出的第一位大于0才会进一 */
            if (isset($number_arr[$key + 1]) && $number_arr[$key + 1] > 0) {
                $further = true;
            }
        } else {
            $key = count($number_arr) - 1;
        }
        $new_number_arr = $this->deletKeyAfter($number_arr, $key, $further);
        /* 去掉后面多余的0 */
        if (end($new_number_arr) == 0) {
            $kv = $this->getZeroKey($new_number_arr);
            $key = $kv['key'];
            $new_number_arr = $this->deletKeyAfter($number_arr, $key);
        }
        /* 过滤完0之后如果最后一位是.则删掉 */
        if (end($new_number_arr) == '.') {
            array_pop($new_number_arr);
        }
        /* 去掉前面多余的0 */
        if ($new_number_arr[0] == 0) {
            $new_number_arr = $this->clearStartZero($new_number_arr, $dotNum);
        }
        /* 返回数组转换成的字符串 */
        return join($new_number_arr);
    }

    /**
     * 获取数组最后一个非0值的键值
     * @param array $arr 要处理的数组
     * @return array 键值
     */
    public function getZeroKey($arr)
    {
        $arr = array_filter($arr);
        end($arr);
        $lastNonZeroKey = key($arr);

        return [
            'value' => $arr[$lastNonZeroKey],
            'key' => $lastNonZeroKey
        ];
    }

    /**
     * 删除数组指定键之后的值
     * @return array 处理过的数组
     */
    public function deletKeyAfter($arr, $key, $further = false)
    {
        for ($i = count($arr); $i > $key; $i--) {
            if ($i < count($arr)) {
                unset($arr[$i]);
            }
        }
        if ($further === true) {
            /* 执行进一 */
            $arr = $this->addOneNum($arr, $key);
        }

        return $arr;
    }

    /**
     * 过滤开头的0
     * @param array $arr 数字的数组
     * @param number $dot 点第一次出现位置
     * @return array 处理后的数组
     */
    public function clearStartZero($arr, $dot)
    {
        /* 小数点前最少要保留一位所以用dot-1 */
        for ($i = 0; $i < intval($dot) - 1; $i++) {
            /* 删除掉0 */
            if ($arr[$i] === 0 || $arr[$i] === '0') {
                unset($arr[$i]);
            } else {
                /* 非0直接弹出 */
                break;
            }
        }
        return $arr;
    }

    /**
     * 将小数执行进一法
     * @param array $arr 数组
     * @param null|bool|int|float|string $key 键
     * @return array 处理过的数组
     */
    public function addOneNum($arr, $key)
    {
        if (is_numeric($arr[$key])) {
            $arr[$key] += 1;
            if ($arr[$key] > 9) {
                /* 如果值加完大于9则删除该元素,使上一位加一 */
                unset($arr[$key]);
                if ($key < 0) {
                    /* 如果key小于0则证明是第一位了所以首位插入为1 */
                    array_unshift($arr, 1);
                } else {
                    /* 递归 */
                    return $this->addOneNum($arr, $key - 1);
                }
            }
        } else {
            /* 递归 */
            unset($arr[$key]);
            return $this->addOneNum($arr, $key - 1);
        }

        return $arr;
    }

    /**
     * 将科学计数法的数字转换为正常的数字
     * 为了将数字处理完美一些，使用部分正则是可以接受的
     * @param string $number
     * @return string
     */
    function convert_scientific_number_to_normal($number)
    {
        if (!preg_match(
            "/^([\\d.]+)[eE]([\\d\\-\\+]+)$/",
            str_replace(array(" ", ","), "", trim($number)),
            $matches
        )) {
            //提取科学计数法中有效的数据，无法处理则直接返回
            return $number;
        }
        //对数字前后的0和点进行处理，防止数据干扰，实际上正确的科学计数法没有这个问题
        $data = preg_replace(array("/^[0]+/"), "", rtrim($matches[1], "0."));
        $length = (int)$matches[2];
        if ($data[0] == ".") {
            //由于最前面的0可能被替换掉了，这里是小数要将0补齐
            $data = "0{$data}";
        }
        //这里有一种特殊可能，无需处理
        if ($length == 0) {
            return $data;
        }
        //记住当前小数点的位置，用于判断左右移动
        $dot_position = strpos($data, ".");
        if ($dot_position === false) {
            $dot_position = strlen($data);
        }
        //正式数据处理中，是不需要点号的，最后输出时会添加上去
        $data = str_replace(".", "", $data);
        if ($length > 0) {
            //如果科学计数长度大于0
            //获取要添加0的个数，并在数据后面补充
            $repeat_length = $length - (strlen($data) - $dot_position);
            if ($repeat_length > 0) {
                $data .= str_repeat('0', $repeat_length);
            }
            //小数点向后移n位
            $dot_position += $length;
            $data = ltrim(substr($data, 0, $dot_position), "0") . "." . substr($data, $dot_position);
        } elseif ($length < 0) {
            //当前是一个负数
            //获取要重复的0的个数
            $repeat_length = abs($length) - $dot_position;
            if ($repeat_length > 0) {
                //这里的值可能是小于0的数，由于小数点过长
                $data = str_repeat('0', $repeat_length) . $data;
            }
            $dot_position += $length; //此处length为负数，直接操作
            if ($dot_position < 1) {
                //补充数据处理，如果当前位置小于0则表示无需处理，直接补小数点即可
                $data = ".{$data}";
            } else {
                $data = substr($data, 0, $dot_position) . "." . substr($data, $dot_position);
            }
        }
        if ($data[0] == ".") {
            //数据补0
            $data = "0{$data}";
        }
        return trim($data, ".");
    }
}
