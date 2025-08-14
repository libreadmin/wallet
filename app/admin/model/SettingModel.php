<?php
/**
 * 系统设置模型
 */
namespace app\admin\model;

use app\common\model\SettingModel as CommonSettingModel;
use think\facade\Cache;

class SettingModel extends CommonSettingModel
{
    /**
     * 编辑数据
     * @param string $key 关键字
     * @param array $value 值
     * @return SettingModel
     */
    public static function editData($key = '', $value = [])
    {
        Cache::delete('setting');
        $data = [
            'values' => json_encode($value, JSON_UNESCAPED_UNICODE)
        ];
        return self::where('key', $key)->update($data);
    }
}
