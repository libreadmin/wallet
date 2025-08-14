<?php
/**
 * 文章模型
 */
namespace app\common\model;

use think\facade\Cache;

class ArticleModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'article';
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
     * 获取指定类型文章
     * @param int $type 类型
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getItem($type = '', $language = '')
    {
        Cache::delete('article:type:' . $type . ':language:' . $language);
        $article_info = Cache::get('article:type:' . $type . ':language:' . $language);
        if (!$article_info) {
            $article_info = self::where('type', $type)->where('language', $language)->field('title, content')->find();
            if ($article_info) {
                $article_info = $article_info->toArray();
                Cache::set('article:type:' . $type . ':language:' . $language, $article_info);
            }
        }
        return $article_info ?: [];
    }
}
