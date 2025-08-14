<?php
/**
 * 即时通讯
 */
namespace app\web\model;

use app\common\model\TalkModel as CommonTalkModel;
use app\web\model\SettingModel;

class TalkModel extends CommonTalkModel
{
    /**
     * 获取全部
     * @param int $user_id 用户ID
     * @return array
     */
    public static function getAll($user_id = 0)
    {
        $id = [];
        $other_user_id = [];
        $talk_list = self::field('max(id) id, user_id, sender_user_id')
            ->where('sender_user_id|user_id', $user_id)
            ->group('user_id,sender_user_id')
            ->order('id desc')
            ->select();
        foreach ($talk_list as $talk_info) {
            if ($talk_info['user_id'] == $user_id) {
                if (!in_array($talk_info['sender_user_id'], $other_user_id)) {
                    $id[] = $talk_info['id'];
                    $other_user_id[] = $talk_info['sender_user_id'];
                }
            } elseif ($talk_info['sender_user_id'] == $user_id) {
                if (!in_array($talk_info['user_id'], $other_user_id)) {
                    $id[] = $talk_info['id'];
                    $other_user_id[] = $talk_info['user_id'];
                }
            }
        }
        if (empty($id)) {
            $id = ['9999999999'];
        }
        $list = self::where('id', 'IN', $id)
            ->field('user_id, sender_user_id, content, create_time')
            ->order('id desc')
            ->with(['user' => function($qurey) {
                $qurey->field('id, avatar, nickname');
            }, 'sender_user' => function($qurey) {
                $qurey->field('id, avatar, nickname');
            }])->select()->toArray();
        $base_setting_info = SettingModel::getItem('base');
        foreach ($list as &$info) {
            if ($info['user_id'] == '0' || $info['sender_user_id'] == '0') {
                $info['user'] = [
                    'id' => 0,
                    'avatar' => $base_setting_info['logo'],
                    'nickname' => $base_setting_info['name']
                ];
            } else {
                if ($info['user_id'] == $user_id) {
                    $info['user'] = $info['sender_user'];
                }
            }
            $info['create_time'] = formatTime($info['create_time'], 1);
            unset($info['user_id']);
            unset($info['sender_user']);
        }
        return $list;
    }
    /**
     * 通过用户获取聊天详情
     * @param int $user_id 用户ID
     * @param int $sender_user_id 发送人用户ID
     * @return array
     */
    public static function getDetailByUser($user_id = 0, $sender_user_id = 0)
    {
        $list = self::where('user_id|sender_user_id', $user_id)
            ->where('user_id|sender_user_id', $sender_user_id)
            ->field('id, user_id, sender_user_id, content, create_time')
            ->order('id asc')
            ->select()->toArray();
        foreach ($list as &$info) {
            $info['create_time'] = strtotime($info['create_time']);
        }
//        $item = [];
//        $im_time = '';
//        $im_mark = '';
//        foreach ($list as &$info) {
//            if ($im_time) {
//                if (strtotime($info['create_time']) - strtotime($im_time) >= 600) {
//                    $im_mark = $info['create_time'];
//                }
//            } else {
//                $im_mark = $info['create_time'];
//            }
//            $item[$im_mark][] = $info;
//            $im_time = $info['create_time'];
//        }
//        $data = [];
//        foreach ($item as $create_time => $im_value) {
//            $data[] = [
//                'date' => formatTime($create_time, 1),
//                'list' => $im_value
//            ];
//        }
        return $list;
    }
    /**
     * 保存内容
     * @param int $sender_user_id 发送人用户ID
     * @param int $user_id 用户ID
     * @param string $content 内容
     * @return \app\common\model\BaseModel
     */
    public static function saveMessage($sender_user_id = 0, $user_id = 0, $content = '')
    {
        return self::add([
            'user_id' => $user_id,
            'sender_user_id' => $sender_user_id,
            'content' => $content
        ]);
    }
    /**
     * 发送系统消息
     * @param int $user_id 用户ID
     * @return \app\common\model\BaseModel
     */
    public static function sendSystemDefaultMessage($user_id = 0)
    {
        $project_setting_info = SettingModel::getItem('project');
        $content = $project_setting_info ? $project_setting_info['talk_default_message'] : '';
        return self::saveMessage(0, $user_id, $content);
    }
}
