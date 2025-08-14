<?php
/**
 * DAPP浏览器设置模型
 */
namespace app\admin\model;

use app\common\model\DappSettingModel as CommonDappSettingModel;

class DappSettingModel extends CommonDappSettingModel
{
    /**
     * 获取全部
     * @param array $data 数据
     * @return array
     */
    public static function getAll($data = [])
    {
        $field = 'id, language, banner, warning';
        $sort = 'id_asc';
        $list = self::list(0, 0, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getInfo($language = '')
    {
        $field = 'id, language, banner, warning';
        $info = self::detail(['language' => $language], $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 保存
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param array $banner 轮播图
     * @param string $warning 风险提示
     * @return \app\common\model\BaseModel
     */
    public static function saveSetting($language = '', $banner = [], $warning = '')
    {
        $info = self::detail(['language' => $language], 'id');
        if ($info) {
            return self::edit(['id' => $info['id'], 'banner' => $banner, 'warning' => $warning]);
        } else {
            return self::add(['language' => $language, 'banner' => $banner, 'warning' => $warning]);
        }
    }
}
