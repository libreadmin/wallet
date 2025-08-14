<?php
/**
 * 协议模型
 */
namespace app\admin\model;

use app\common\model\AgreementModel as CommonAgreementModel;
use think\facade\Cache;

class AgreementModel extends CommonAgreementModel
{
    /**
     * 保存
     * @param int $type 类型，1用户协议，2隐私政策
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $content 内容
     * @return AgreementModel
     */
    public static function submit($type = 0, $language = '', $content = '')
    {
        Cache::delete('agreement:type:' . $type . ':language:' . $language);
        return self::where('type', $type)->where('language', $language)->update(['content' => $content]);
    }
}
