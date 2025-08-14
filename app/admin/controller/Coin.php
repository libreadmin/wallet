<?php
/**
 * 代币
 */
namespace app\admin\controller;

use app\admin\model\CoinModel;
use app\admin\model\ChainModel;
use app\common\service\Web3Service;

class Coin extends BaseController
{
    /**
     * 搜索用基本信息
     * @param
     * @return \think\response\Json
     */
    public function search_base()
    {
        $data = [
            'chain' => ChainModel::getOption()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 列表
     * @param int $page 页码
     * @param int|string $chainid 链ID
     * @param int $is_top 是否热门，1是，0否
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $chainid = '', $is_top = '', $keywords = '')
    {
        $post_data = $this->request->post();
        $coin_list = CoinModel::getList($page, $post_data);
        return $this->json(200, 'Success', $coin_list);
    }
    /**
     * 添加
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $name 名称
     * @param string $symbol 符号
     * @param string $decimals 精度
     * @param string $image 图片
     * @param int $is_top 是否热门，1是，0否
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($chainid = '', $address = '', $name = '', $symbol = '', $decimals = '', $image = '', $is_top = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'CoinValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (CoinModel::isExist(['chainid' => $chainid, 'address' => $address])) {
            return $this->json(400, '代币已存在，请不要重复添加');
        }
        $post_data = $this->request->post();
        if (CoinModel::submitAdd($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id 代币ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $coin_info = CoinModel::getInfo($id);
        return $this->json(200, 'Success', $coin_info);
    }
    /**
     * 编辑
     * @param int $id Coin地址ID
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $name 名称
     * @param string $symbol 符号
     * @param string $decimals 精度
     * @param string $image 图片
     * @param int $is_top 是否热门，1是，0否
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $chainid = '', $address = '', $name = '', $symbol = '', $decimals = '', $image = '', $is_top = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'CoinValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (CoinModel::isExist(['chainid' => $chainid, 'address' => $address], $id)) {
            return $this->json(400, '代币已存在，请不要重复添加');
        }
        $coin_info = CoinModel::detail($id, 'id');
        if (empty($coin_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (CoinModel::submitEdit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 代币ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'CoinValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $coin_info = CoinModel::detail($id, 'id');
        if (empty($coin_info)) {
            return $this->json(400, '未查到数据');
        }
        if (CoinModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
    /**
     * 搜索用基本信息
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @return \think\response\Json
     */
    public function token_info($chainid = '', $address = '')
    {
        $validate = $this->validate($this->request->post(), 'CoinValidate.read_token_info');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $rpc_url = ChainModel::getRpcUrlByChainid($chainid);
        if (!$rpc_url) {
            return $this->json(400, '链ID不存在');
        }
        $coin_info = Web3Service::getTokenInfo($rpc_url, $address);
        if (!$coin_info) {
            $coin_info = [
                'address' => $address,
                'name' => '',
                'symbol' => '',
                'decimals' => '',
                'total_supply' => ''
            ];
        }
        return $this->json(200, 'Success', $coin_info);
    }
}
