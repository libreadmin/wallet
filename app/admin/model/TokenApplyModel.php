<?php
/**
 * 代币申请模型
 */
namespace app\admin\model;

use app\common\model\TokenApplyModel as CommonTokenApplyModel;
use app\admin\model\TokenModel;
use app\admin\model\CoinModel;

class TokenApplyModel extends CommonTokenApplyModel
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
        $field = 'id, chainid, address, name, symbol, decimals, image, status, create_time, verify_time';
        $sort = 'id_desc';
        $list = self::list($rows, $page, $data, $sort, $field);
        return $list->toArray();
    }
    /**
     * 获取编辑用详情
     * @param int $id 代币申请ID
     * @return array
     */
    public static function getInfo($id = 0)
    {
        $field = 'id, chainid, address, name, symbol, decimals, image, introduction';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取详情
     * @param int $id 代币申请ID
     * @return array
     */
    public static function getDetail($id = 0)
    {
        $field = 'id, chainid, address, name, symbol, decimals, image, introduction, create_time, status, fail_cause, verify_time';
        $info = self::detail($id, $field);
        if ($info) {
            $info = $info->toArray();
        }
        return $info;
    }
    /**
     * 获取已通过次数
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $start_date 开始时间
     * @param string $end_date 结束时间
     * @return int
     */
    public static function getSuccessNum($chainid = '', $address = '', $start_date = '', $end_date = '')
    {
        $data = [
            'chainid' => $chainid,
            'address' => $address,
            'status' => '1'
        ];
        if ($start_date) {
            $data['verify_time_start'] = strtotime($start_date);
        }
        if ($end_date) {
            $data['verify_time_end'] = strtotime($end_date);
        }
        return self::num($data);
    }
    /**
     * 通过
     * @param int $id 代币申请ID
     * @param int $is_top 是否热门，0否，1是
     * @return bool
     */
    public static function success($id = '', $is_top = 0)
    {
        self::startTrans();
        try {
            $apply_info = self::detail($id, 'id, chainid, address, name, symbol, image, decimals, introduction');
            self::where('id', $id)->update(['status' => 1, 'verify_time' => time()]);
            $token_info = TokenModel::getByChainidAndAddress($apply_info['chainid'], $apply_info['address']);
            if ($token_info) {
                TokenModel::edit([
                    'id' => $apply_info['id'],
                    'image' => $apply_info['image'],
                    'introduction' => $apply_info['introduction']
                ]);
            } else {
                TokenModel::add([
                    'chainid' => $apply_info['chainid'],
                    'address' => $apply_info['address'],
                    'name' => $apply_info['name'],
                    'symbol' => $apply_info['symbol'],
                    'image' => $apply_info['image'],
                    'decimals' => $apply_info['decimals'],
                    'introduction' => $apply_info['introduction']
                ]);
            }
            if ($is_top) {
                $coin_info = CoinModel::getByChainidAndAddress($apply_info['chainid'], $apply_info['address']);
                if ($coin_info) {
                    CoinModel::edit([
                        'id' => $apply_info['id'],
                        'image' => $apply_info['image']
                    ]);
                } else {
                    CoinModel::add([
                        'chainid' => $apply_info['chainid'],
                        'address' => $apply_info['address'],
                        'name' => $apply_info['name'],
                        'symbol' => $apply_info['symbol'],
                        'image' => $apply_info['image'],
                        'decimals' => $apply_info['decimals']
                    ]);
                }
            }
            self::commit();
            return true;
        } catch (\Exception $e) {
            print_r($e);
            self::rollback();
            return false;
        }
    }
    /**
     * 驳回
     * @param int $id 代币申请ID
     * @param string $fail_cause 驳回原因
     * @return bool
     */
    public static function fail($id = '', $fail_cause = '')
    {
        return !!self::where('id', $id)->update(['status' => 2, 'fail_cause' => $fail_cause, 'verify_time' => time()]);
    }
}
