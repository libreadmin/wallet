<?php
/**
 * 语言枚举
 */
namespace app\common\enum;

class LanguageEnum extends BaseEnum
{
    /**
     * 中文
     * @const int
     */
    const CN = 'cn';
    /**
     * 英文
     * @const int
     */
    const EN = 'en';
    /**
     * 韩文
     * @const int
     */
    const KOR = 'kor';
    /**
     * 日文
     * @const int
     */
    const JP = 'jp';
    /**
     * 繁体中文
     * @const int
     */
    const CHT = 'cht';
    /**
     * 获取枚举
     * @param
     * @return array
     */
    public static function data()
    {
        return [
            self::CN => [
                'name' => '中文',
                'value' => self::CN
            ],
            self::EN => [
                'name' => '英文',
                'value' => self::EN
            ],
            self::KOR => [
                'name' => '韩文',
                'value' => self::KOR
            ],
            self::JP => [
                'name' => '日文',
                'value' => self::JP
            ],
            self::CHT => [
                'name' => '繁体中文',
                'value' => self::CHT
            ]
        ];
    }
}
