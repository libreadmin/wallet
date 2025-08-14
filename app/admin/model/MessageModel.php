<?php
/**
 * 消息模型
 */
namespace app\admin\model;

use app\common\model\MessageModel as CommonMessageModel;

class MessageModel extends CommonMessageModel
{
    /**
     * 获取列表
     * @param int $page 页码
     * @param array $data 数据
     * @return array
     */
    public static function getList($page = 1, $data = [])
    {
        $rows = 10;
        $field = 'id, title_cn, title_en, create_time';
        $sort = 'id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 消息ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, title_cn, title_en, title_kor, title_jp, title_cht, content_cn, content_en, content_kor, content_jp, content_cht';
        $message_info = self::detail($id, $field);
        if ($message_info) {
            $message_info = $message_info->toArray();
        }
        return $message_info;
    }
}
