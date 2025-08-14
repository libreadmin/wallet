<?php
/**
 * 消息
 */
namespace app\web\model;

use app\common\model\MessageModel as CommonMessageModel;

class MessageModel extends CommonMessageModel
{
    /**
     * 获取全部
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getAll($language = '')
    {
        $field = 'id, title_' . $language . ', content_' . $language . ', create_time';
        $sort = 'id_desc';
        $list = self::list(0, 0, [], $sort, $field)->toArray();
        $item = [];
        foreach ($list as $info) {
            $title = $info['title_' . $language];
            $content = $info['content_' . $language];
            $content_str = strip_tags(str_replace('<br>', '', $content));
            $content = mb_substr($content_str, 0, 100);
            if ($content != $content_str) $content .= '...';
            unset($info['title_' . $language]);
            unset($info['content_' . $language]);
            $item[] = [
                'id' => $info['id'],
                'avatar' => '',
                'nickname' => '',
                'title' => $title,
                'content' => $content,
                'create_time' => date('Y-m-d H:i', strtotime($info['create_time']))
            ];
        }
        return $item;
    }
    /**
     * 获取详情
     * @param int $id 消息ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return array
     */
    public static function getDetail($id = '', $language = '')
    {
        $field = 'id, title_' . $language . ', content_' . $language . ', create_time';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
            $info['avatar'] = '';
            $info['nickname'] = '';
            $info['create_time'] = date('Y-m-d H:i', strtotime($info['create_time']));
            $info['title'] = $info['title_' . $language];
            $info['content'] = $info['content_' . $language];
            unset($info['title_' . $language]);
            unset($info['content_' . $language]);
        }
        return $info ?? [];
    }
}
