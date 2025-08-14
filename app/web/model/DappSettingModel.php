<?php
/**
 * DAPP浏览器设置模型
 */
namespace app\web\model;

use app\common\model\DappSettingModel as CommonDappSettingModel;

class DappSettingModel extends CommonDappSettingModel
{
    /**
     * 通过语言获取详情
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array|null
     */
    public static function getByLanguage($language = '')
    {
        $field = 'warning, banner';
        $info = self::detail(['language' => $language], $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
}
