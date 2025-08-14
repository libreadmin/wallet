<?php
/**
 * 聊天模型
 */
namespace app\admin\model;

use app\common\model\TalkModel as CommonTalkModel;

class TalkModel extends CommonTalkModel
{
    /**
     * 获取用户聊天记录
     * @param int $user_id 用户ID
     * @return array
     */
    public static function getAllByUser($user_id = 0)
    {
        $field = 'id, user_id, sender_user_id, content, create_time';
        $sort = 'id_asc';
        $list = self::list(0, 0, ['user_id_all' => $user_id], $sort, $field);
        return $list->toArray();
    }
    /**
     * 回复
     * @param int $user_id 用户ID
     * @param string $content 内容
     * @return \app\common\model\BaseModel
     */
    public static function answer($user_id = '', $content = '')
    {
        return self::add([
            'user_id' => $user_id,
            'sender_user_id' => 0,
            'content' => $content
        ]);
    }
}
