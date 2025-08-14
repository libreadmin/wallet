<?php
/**
 * 货币汇率模型
 */
namespace app\web\model;

use app\common\model\CurrencyModel as CommonCurrencyModel;

class CurrencyModel extends CommonCurrencyModel
{
    /**
     * 获取汇率
     * @param string $currency 货币，cny人民币，usd美元，krw韩元，jpy日元
     * @return int
     */
    public static function getRateByCurrency($currency = '')
    {
        $info = self::detail(['currency' => $currency], 'rate');
        return $info ? $info['rate'] : 0;
    }
}
