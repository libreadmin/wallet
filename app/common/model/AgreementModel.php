<?php
/**
 * 协议模型
 */
namespace app\common\model;

use think\facade\Cache;

class AgreementModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'agreement';
    /**
     * 自动更新
     * @var string
     */
    protected $updateTime = 'update_time';
    /**
     * 停止自动插入
     * @var bool
     */
    protected $createTime = false;
    /**
     * 获取指定类型协议
     * @param int $type 类型
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getItem($type = 0, $language = '')
    {
        Cache::delete('agreement:type:' . $type . ':language:' . $language);
        $agreement_info = Cache::get('agreement:type:' . $type . ':language:' . $language);
        if (!$agreement_info) {
            $agreement_info = self::where('type', $type)->where('language', $language)->field('title, content')->find();
            if ($agreement_info) {
                $agreement_info = $agreement_info->toArray();
                Cache::set('agreement:type:' . $type . ':language:' . $language, $agreement_info);
            }
        }
        return $agreement_info ?: [];
    }
}
