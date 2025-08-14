<?php
/**
 * 邀请任务模型
 */
namespace app\web\model;

use app\common\model\InviteTaskModel as CommonInviteTaskModel;

class InviteTaskModel extends CommonInviteTaskModel
{
    /**
     * 根据全部列表
     * @param
     * @return array
     */
    public static function getAll()
    {
        $list = self::getListByType();
        $every_list = [];
        $day_list = [];
        $total_list = [];
        foreach($list as $info) {
            $text = self::toText($info['type'], $info['num'], $info['bonus']);
            $info['title'] = $text['title'];
            $info['description'] = $text['description'];
            if ($info['type'] == '1') {
                $every_list[] = $info;
            } elseif ($info['type'] == '2') {
                $day_list[] = $info;
            } elseif ($info['type'] == '3') {
                $total_list[] = $info;
            }
        }
        return array_merge($every_list, $day_list, $total_list);
    }
    /**
     * 根据类型获取列表
     * @param int $type 类型，1每邀请，2每日邀请达到，3总邀请达到
     * @return array
     */
    public static function getListByType($type = 0)
    {
        $list = self::list(0, 0, ['type' => $type], 'sort asc,id asc', 'id, type, num, bonus');
        return $list->toArray();
    }
    /**
     * 获取详情
     * @param int $id 任务ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $info = self::detail($id, 'type, num, bonus, duration');
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 转文字
     * @param int $type 类型，1每邀请，2每日邀请达到，3总邀请达到
     * @param int $num 人数
     * @param int $bonus 获得加成，单位%
     * @return array
     */
    public static function toText($type = 0, $num = 0, $bonus = 0)
    {
        if ($type == '1') {
            $title = '分享邀请' . ($num > 1 ? $num . '人' : '');
            $description = '成功分享将会获得' . $bonus . '%加成';
        } elseif ($type == '2') {
            $title = '今日邀请' . $num . '人';
            $description = '今日成功分享将会获得' . $bonus . '%加成';
        } elseif ($type == '3') {
            $title = '累计邀请' . $num . '人';
            $description = '累加成功分享将会获得' . $bonus . '%加成';
        }
        return [
            'title' => $title ?? '',
            'description' => $description ?? ''
        ];
    }
}
