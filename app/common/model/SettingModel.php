<?php
/**
 * 系统设置模型
 */
namespace app\common\model;

use think\facade\Cache;

class SettingModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'setting';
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
     * 获取值
     * @param string $value 值
     * @return array
     */
    public function getValuesAttr($value)
    {
        return json_decode($value, true);
    }
    /**
     * 设置值
     * @param array $value 值
     * @return string
     */
    public function setValuesAttr($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    /**
     * 获取指定项设置
     * @param string $key 指定项
     * @return array
     */
    public static function getItem($key)
    {
        $data = self::getAll();
        return isset($data[$key]) ? $data[$key]['values'] : [];
    }
    /**
     * 获取全部系统设置
     * @param
     * @return array
     */
    public static function getAll()
    {
        Cache::delete('setting');
        $setting_info = Cache::get('setting', []);
        if (!$setting_info) {
            $setting_list = self::field('key, describe, values')->select()->toArray();
            $setting_list = empty($setting_list) ? [] : array_column($setting_list, null, 'key');
            $setting_info = array_merge_multiple(self::defaultData(), $setting_list);
            Cache::set('setting', $setting_info);
        }
        return $setting_info;
    }
    /**
     * 默认配置
     * @param
     * @return array
     */
    private static function defaultData()
    {
        return [
            'base' => [
                'key' => 'base',
                'describe' => '基本设置',
                'values' => [
                    'name' => '', // 名称
                    'logo' => '', // logo
                    'email' => '' // 联系邮箱
                ],
            ],
            'project' => [
                'key' => 'project',
                'describe' => '项目设置',
                'values' => [
                    'default_chain_id' => '', // 默认链ID
                    'wallet_default_name' => '', //钱包默认名称
                    'miss_default_image' => '', // 无图时默认图
                    'user_default_avatar' => '', // 用户默认头像
                    'talk_default_message' => '' // 系统聊天默认留言内容
                ],
            ],
            'currency' => [
                'key' => 'currency',
                'describe' => '汇率设置',
                'values' => [
                    'usd' => '', // USD
                    'cny' => '', // CNY
                    'jpy' => '', // JPY
                    'krw' => '' // KRW
                ]
            ],
            'market' => [
                'key' => 'market',
                'describe' => '行情设置',
                'values' => [
                    'banner' => [] // 轮播图
                ]
            ]
        ];
    }
}
