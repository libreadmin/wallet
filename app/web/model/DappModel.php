<?php
/**
 * DAPP浏览器模型
 */
namespace app\web\model;

use app\common\model\DappModel as CommonDappModel;

class DappModel extends CommonDappModel
{
    /**
     * 获取全部
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型
     * @return array
     */
    public static function getRecommend($language = '', $type = '')
    {
        $field = 'id, image, name_' . $language . ', description_' . $language . ', url';
        $sort = 'sort_asc,id_desc';
        $data = [
            'is_recommend' => '1',
            'type' => $type
        ];
        $list = self::list(0, 0, $data, $sort, $field)->each(function($item) use($language) {
            $item['name'] = $item['name_' . $language];
            $item['description'] = $item['description_' . $language];
            unset($item['name_' . $language]);
            unset($item['description_' . $language]);
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 获取全部
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param int $type 类型
     * @param int $chainid 链ID
     * @param string $keywords 关键词
     * @return array
     */
    public static function getAll($language = '', $type = 0, $chainid = 0, $keywords = '')
    {
        $field = 'id, image, name_' . $language . ', description_' . $language . ', url';
        $sort = 'sort_asc,id_desc';
        $data = [
            'type' => $type,
            'chainid' => $chainid,
            'keywords' => $keywords
        ];
        $list = self::list(0, 0, $data, $sort, $field)->each(function($item) use($language) {
            $item['name'] = $item['name_' . $language];
            $item['description'] = $item['description_' . $language];
            unset($item['name_' . $language]);
            unset($item['description_' . $language]);
            return $item;
        });
        return $list->toArray();
    }
    /**
     * 通过ID查记录
     * @param int $id ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getById($id = 0, $language = '')
    {
        $field = 'chainid, image, name_' . $language . ', description_' . $language . ', url, twitter, telegram, discord';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
            $info['name'] = $info['name_' . $language];
            $info['description'] = $info['description_' . $language];
            $info['chain'] = ChainModel::getListByChainid($info['chainid']);
            unset($info['chainid']);
            unset($info['name_' . $language]);
            unset($info['description_' . $language]);
            return $info;
        }
        return [];
    }
}
