<?php
/**
 * 文章模型
 */
namespace app\admin\model;

use app\common\model\ArticleModel as CommonArticleModel;
use think\facade\Cache;

class ArticleModel extends CommonArticleModel
{
    /**
     * 保存
     * @param int $type 类型，1创建钱包，2导入钱包，3如何收藏DAPP，4新功能介绍，5冷钱包
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @param string $content 内容
     * @return ArticleModel
     */
    public static function submit($type = 0, $language = '', $content = '')
    {
        Cache::delete('article:type:' . $type . ':language:' . $language);
        return self::where('type', $type)->where('language', $language)->update(['content' => $content]);
    }
}
