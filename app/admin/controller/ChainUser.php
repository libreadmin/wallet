<?php
/**
 * 链用户自定义
 */
namespace app\admin\controller;

use app\admin\model\ChainUserModel;

class ChainUser extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param int|string $is_main 主网，0否，1是，空全部
     * @param string $chainid 链ID
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $is_main = '', $chainid = '', $keywords = '')
    {
        $post_data = $this->request->post();
        $chain_list = ChainUserModel::getList($page, $post_data);
        return $this->json(200, 'Success', $chain_list);
    }
    /**
     * 添加
     * @param string $rpc_url RPC地址
     * @param string $rpc_name RPC地址名称
     * @param string $chainid 链ID
     * @param string $name 链名称
     * @param string $full_name 链全称
     * @param string $token_image 主币图片
     * @param string $token_name 主币名称
     * @param string $symbol 主币符号
     * @param string $decimals 主币精度
     * @param string $total_supply 发行量
     * @param string $image 链图片
     * @param string $transaction_explorer_url 浏览器地址
     * @param string $explorer_url_address 区块链浏览器地址查询
     * @param string $explorer_url_block 区块链浏览器区块查询
     * @param string $explorer_url_tx 区块链浏览器交易查询
     * @param string $explorer_api 浏览器API
     * @param int $is_main 是否主网，0否，1是
     * @param string $introduction 介绍
     * @return \think\response\Json
     */
    public function add($rpc_url = '', $rpc_name = '', $chainid = '', $name = '', $full_name = '', $token_image = '', $token_name = '', $symbol = '', $decimals = '', $total_supply = '', $image = '', $transaction_explorer_url = '', $explorer_url_address = '', $explorer_url_block = '', $explorer_url_tx = '', $explorer_api = '', $is_main = 0, $introduction = '')
    {
        $validate = $this->validate($this->request->post(), 'ChainUserValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (ChainUserModel::isExist(['chainid' => $chainid])) {
            return $this->json(400, '链已存在，请不要重复添加');
        }
        $post_data = $this->request->post();
        if (ChainUserModel::submitAdd($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id 链ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $chain_info = ChainUserModel::getInfo($id);
        return $this->json(200, 'Success', $chain_info);
    }
    /**
     * 编辑
     * @param int $id 链ID（表）
     * @param string $chainid 链ID
     * @param string $name 链名称
     * @param string $full_name 链全称
     * @param string $token_image 主币图片
     * @param string $token_name 主币名称
     * @param string $symbol 主币符号
     * @param string $decimals 主币精度
     * @param string $total_supply 发行量
     * @param string $image 链图片
     * @param string $transaction_explorer_url 浏览器地址
     * @param string $explorer_url_address 区块链浏览器地址查询
     * @param string $explorer_url_block 区块链浏览器区块查询
     * @param string $explorer_url_tx 区块链浏览器交易查询
     * @param string $explorer_api 浏览器API
     * @param int $is_main 是否主网，0否，1是
     * @param string $introduction 介绍
     * @return \think\response\Json
     */
    public function edit($id = 0, $chainid = '', $name = '', $full_name = '', $token_image = '', $token_name = '', $symbol = '', $decimals = '', $total_supply = '', $image = '', $transaction_explorer_url = '', $explorer_url_address = '', $explorer_url_block = '', $explorer_url_tx = '', $explorer_api = '', $is_main = 0, $introduction = '')
    {
        $validate = $this->validate($this->request->post(), 'ChainUserValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (ChainUserModel::isExist(['chainid' => $chainid], $id)) {
            return $this->json(400, '链已存在，请不要重复添加');
        }
        $chain_info = ChainUserModel::detail($id, 'id, rpc_id, rpc_url');
        if (empty($chain_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        $post_data['rpc_id'] = $chain_info['rpc_id'];
        $post_data['rpc_url'] = $chain_info['rpc_url'];
        if (ChainUserModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id 链ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'ChainUserValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $chain_info = ChainUserModel::detail($id, 'id');
        if (empty($chain_info)) {
            return $this->json(400, '未查到数据');
        }
        if (ChainUserModel::submitDel($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
