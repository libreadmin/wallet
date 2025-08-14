<?php
/**
 * 枚举基类
 */
namespace app\common\enum;

class BaseEnum
{
    /**
     * 获取名
     * @param string|int $value
     * @return string
     */
    public static function getName($value)
    {
        $data = self::getEnum($value);
        return $data['name'] ?? '';
    }
    /**
     * 获取枚举对
     * @param string|int $value
     * @return array
     */
    public static function getEnum($value)
    {
        $data = static::data();
        return $data[$value] ?? [];
    }
}
