<?php
/**
 * 模型基类
 */
namespace app\common\model;

use think\Model;

class BaseModel extends Model
{
    /**
     * 自动写入时间
     * @var bool
     */
    protected $autoWriteTimestamp = true;
    /**
     * 停止更新修改时间
     * @var bool
     */
    protected $updateTime = false;
    /**
     * 检验数据是否存在
     * @param array $data 查询数据
     * @param int $exist_id 排除ID
     * @param int $is_delete 是否带删除判断，0否，1是
     * @return bool
     */
    public static function isExist($data, $exist_id = 0, $is_delete = 1)
    {
        if ($exist_id) {
            $data['id_not'] = $exist_id;
        }
        return (bool)self::num($data, $is_delete);
    }
    /**
     * 获取详情
     * @param string|array $data 查询数据
     * @param string $field 所需字段
     * @param array $with 关联模型
     * @param string $sort 排序条件
     * @param int $is_delete 是否带删除判断，0否，1是
     * @param int $is_echo_sql 是否输出sql，0否，1是
     * @return BaseModel|array|mixed|Model|null
     */
    public static function detail($data, $field = '', $with = [], $sort = '', $is_delete = 1, $is_echo_sql = 0)
    {
        if (is_array($data)) {
            $where = static::setWhere($data);
        } else {
            $where = ['id' => (int)$data];
        }
        $info = static::where($where);
        $is_delete && $info->where(['delete_time' => 0]);
        if (!empty($with)) {
            $info->with($with);
        }
        if (!empty($field)) {
            $info->field($field);
        }
        if (!empty($sort)) {
            $order = static::setOrder($sort);
            $info->order($order);
        }
        if ($is_echo_sql) {
            return $info->fetchSql()->find();
        }
        return $info->find();
    }
    /**
     * 获取列表
     * @param int $rows 每页显示数量
     * @param int $page 页码
     * @param array $data 查询数据
     * @param string $sort 排序条件
     * @param string $field 所需字段
     * @param array $with 预载入
     * @param int $is_delete 是否带删除判断，0否，1是
     * @param int $is_echo_sql 是否输出sql，0否，1是
     * @return BaseModel[]|array|\think\Collection|\think\Paginator
     */
    public static function list($rows = 10, $page = 1, $data = [], $sort = '', $field = '', $with = [], $is_delete = 1, $is_echo_sql = 0)
    {
        $where = static::setWhere($data);
        $list = static::where($where);
        $is_delete && $list->where(['delete_time' => 0]);
        $order = static::setOrder($sort);
        $list->order($order);
        if (!empty($with)) {
            $list->with($with);
        }
        if (!empty($field)) {
            $list->field($field);
        }
        if ($is_echo_sql) {
            if (!empty($rows)) {
                return $list->limit($rows)->fetchSql()->select();
            } else {
                return $list->fetchSql()->select();
            }
        }
        if (!empty($rows) && !empty($page)) {
            $list = $list->paginate($rows, false);
        } elseif (!empty($rows)) {
            $list = $list->limit($rows)->select();
        } else {
            $list = $list->select();
        }
        return $list;
    }
    /**
     * 获取数量
     * @param array $data 查询条件
     * @param int $is_delete 是否带删除判断，0否，1是
     * @return int
     */
    public static function num($data = [], $is_delete = 1)
    {
        $where = static::setWhere($data);
        $list = static::where($where);
        $is_delete && $list->where(['delete_time' => 0]);
        return $list->count();
    }
    /**
     * 获取总和
     * @param string $field 字段
     * @param array $data 查询条件
     * @param int $is_delete 是否带删除判断，0否，1是
     * @return float
     */
    public static function total($field = '', $data = [], $is_delete = 1)
    {
        $where = static::setWhere($data);
        $list = static::where($where);
        $is_delete && $list->where(['delete_time' => 0]);
        return $list->sum($field);
    }
    /**
     * 创建
     * @param array $data 数据
     * @return BaseModel
     */
    public static function add($data = [])
    {
        $post_data = static::setSave($data);
        return static::create($post_data);
    }
    /**
     * 批量创建
     * @param array $data 数据
     * @return int
     */
    public static function addAll($data = [])
    {
        $create_time = time();
        $data_all = [];
        foreach ($data as $info) {
            $new_data = static::setSave($info);
            $new_data['create_time'] = $create_time;
            $data_all[] = $new_data;
        }
        return static::insertAll($data_all);
    }
    /**
     * 编辑
     * @param array $data 数据
     * @return BaseModel
     */
    public static function edit($data = [])
    {
        $post_data = static::setSave($data);
        return static::update($post_data);
    }
    /**
     * 删除
     * @param string|array $data 查询数据
     * @param int $is_destroy 是否彻底删除，0否，1是
     * @return BaseModel|bool
     */
    public static function del($data = [], $is_destroy = 0)
    {
        if (is_array($data)) {
            $where = static::setWhere($data);
        } else {
            $where = ['id' => (int)$data];
        }
        $static = static::where($where);
        if (empty($is_destroy)) {
            return $static->update(['delete_time' => time()]);
        } else {
            return $static->delete();
        }
    }
}
