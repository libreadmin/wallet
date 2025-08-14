<?php
/**
 * 文章
 */
namespace app\web\controller;

use app\web\model\ArticleModel;

class Article extends BaseController
{
    /**
     * 详情
     * @param string $type 类型，1如何收藏Dapp
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function detail($type = 0, $language = '')
    {
        $language = $this->language2number($language);
        $data = ArticleModel::getItem($type, $language);
        return $this->json(200, 'Success', $data);
    }
    /**
     * 语言文本转数字
     * @param string $text 文本
     * @return int
     */
    private function language2number($text = '')
    {
        switch ($text) {
            case 'cn':
                $value = 1;
                break;
            case 'en':
                $value = 2;
                break;
            case 'kor':
                $value = 3;
                break;
            default:
                $value = 0;
        }
        return $value;
    }
}
