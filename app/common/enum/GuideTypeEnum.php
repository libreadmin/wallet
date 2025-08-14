<?php
/**
 * 指南类型枚举
 */
namespace app\common\enum;

class GuideTypeEnum extends BaseEnum
{
    /**
     * 获取枚举
     * @param
     * @return array
     */
    public static function data()
    {
        return [
            1 => [
                'name' => '安全知识',
                'value' => 1
            ],
            2 => [
                'name' => '资产',
                'value' => 2
            ],
            3 => [
                'name' => '币种',
                'value' => 3
            ],
            4 => [
                'name' => '密钥',
                'value' => 4
            ]
        ];
    }
}
