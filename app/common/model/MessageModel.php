<?php
/**
 * 消息模型
 */
namespace app\common\model;

class MessageModel extends BaseModel
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'message';
    /**
     * 更新修改时间
     * @var bool
     */
    protected $updateTime = 'update_time';
    /**
     * 获取data
     * @param array $data 数据
     * @return array
     */
    protected static function setSave($data = [])
    {
        $save_data = [
            'title_cn' => $data['title_cn'] ?? '',
            'title_en' => $data['title_en'] ?? '',
            'title_kor' => $data['title_kor'] ?? '',
            'title_jp' => $data['title_jp'] ?? '',
            'title_cht' => $data['title_cht'] ?? '',
            'content_cn' => $data['content_cn'] ?? '',
            'content_en' => $data['content_en'] ?? '',
            'content_kor' => $data['content_kor'] ?? '',
            'content_jp' => $data['content_jp'] ?? '',
            'content_cht' => $data['content_cht'] ?? '',
            'admin_id' => $data['admin_id'] ?? 0
        ];
        if (!empty($data['id'])) {
            $save_data['id'] = $data['id'];
        }
        return $save_data;
    }
    /**
     * 获取where
     * @param array $data 数据
     * @return array
     */
    protected static function setWhere($data = [])
    {
        $where = [];
        if (!empty($data['id'])) {
            $where[] = ['id', '=', $data['id']];
        }
        if (!empty($data['keywords'])) {
            $where[] = ['title_cn|title_en|title_kor|title_jp|title_cht', 'LIKE', '%' . $data['keywords'] . '%'];
        }
        if (!empty($data['id_not'])) {
            $where[] = ['id', '<>', $data['id_not']];
        }
        return $where;
    }
    /**
     * 获取order
     * @param string $sort 排序条件
     * @return array
     */
    protected static function setOrder($sort = '')
    {
        $sort = explode(',', $sort);
        $order = [];
        if (!empty($sort) && is_array($sort)) {
            foreach ($sort as $value) {
                switch ($value) {
                    case 'id_desc':
                        $order['id'] = 'desc';
                        break;
                    case 'id_asc':
                        $order['id'] = 'asc';
                        break;
                }
            }
        }
        if (empty($order)) {
            $order['id'] = 'desc';
        }
        return $order;
    }
}
