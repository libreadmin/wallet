<?php
/**
 * 自定义代币
 */
namespace app\web\controller;

use app\web\model\TokenModel;
use app\web\model\TokenApplyModel;
use app\web\model\ChainUserModel;
use app\common\service\Web3Service;
use think\facade\Cache;

class Token extends BaseController
{
    /**
     * 申请上新币
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $account 申请人账号
     * @return \think\response\Json
     */
    public function apply($chainid = '', $address = '', $account = '')
    {
        $chainid = trim($chainid);
        $address = trim($address);
        $account = trim($account);
        if (empty($chainid) || !is_numeric($chainid) || empty($address) || empty($account)) {
            return $this->json(400, 'Parameter error');
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (!$rpc_url) {
            return $this->json(400, 'Error');
        }
        $apply_status = TokenApplyModel::getApplyStatus($chainid, $address);
        if ($apply_status == '0') {
            return $this->json(400, '该地址正在审核中，不能再次提交');
        } elseif ($apply_status == '1') {
            return $this->json(400, '该地址正在审核中，不能再次提交');
        } else {
            $token_info = TokenModel::getByAddress($chainid, $address);
            if ($token_info) {
                return $this->json(400, '代币已存在，不能再次提交');
            }
        }
        $web3_token_info = Web3Service::getTokenInfo($rpc_url, $address);
        if (!$web3_token_info) {
            return $this->json(400, '未查到代币');
        }
        $data = [
            'chainid' => $chainid,
            'address' => $address,
            'account' => $account,
            'name' => $web3_token_info['name'],
            'decimals' => $web3_token_info['decimals'],
            'symbol' => $web3_token_info['symbol']
        ];
        if (TokenApplyModel::add($data)) {
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 获取上图费用
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $account 申请人账号
     * @return \think\response\Json
     */
    public function getApplyBase($chainid = '', $address = '', $account = '')
    {
        $chainid = trim($chainid);
        $address = trim($address);
        $account = trim($account);
        if (empty($chainid) || !is_numeric($chainid) || empty($address) || empty($account)) {
            return $this->json(400, 'Parameter error');
        }
        $name = strtoupper('apply_new:chainid:' . $chainid . ':address:' . $address);
        $apply_new_info = Cache::get($name);
        if (!$apply_new_info) {
            $apply_new_info = [
                'fee' => 1 + bcdiv(rand(100000, 999999), 10000000000, 6),
                'time' => time() + 3600
            ];
            Cache::set($name, $apply_new_info, $apply_new_info['time'] + 600);
        } else {
            if ($apply_new_info['time'] < time()) {
                $apply_new_info = [
                    'fee' => 1 + bcdiv(rand(100000, 999999), 10000000000, 6),
                    'time' => time() + 3600
                ];
                Cache::set($name, $apply_new_info, $apply_new_info['time'] + 600);
            }
        }
        return $this->json(200, 'Success', [
            'chainid' => $chainid,
            'address' => $address,
            'fee' => $apply_new_info['fee'],
            'expire_time' => $apply_new_info['time']
        ]);
    }
    /**
     * 完善图片和介绍
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $account 申请人账号
     * @param string $image 图片
     * @param string $introduction 简介
     * @return \think\response\Json
     */
    public function perfect($chainid = '', $address = '', $account = '', $image = '', $introduction = '')
    {
        $chainid = trim($chainid);
        $address = trim($address);
        $account = trim($account);
        if (empty($chainid) || !is_numeric($chainid) || empty($address) || empty($account)) {
            return $this->json(400, 'Parameter error');
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (!$rpc_url) {
            return $this->json(400, 'Error');
        }
        $apply_status = TokenApplyModel::getApplyStatus($chainid, $address);
        if ($apply_status == '0') {
            return $this->json(400, '该代币正在审核中，不能再次提交');
        }
        $web3_token_info = Web3Service::getTokenInfo($rpc_url, $address);
        if (!$web3_token_info) {
            return $this->json(400, '未查到该代币');
        }
        $data = [
            'chainid' => $chainid,
            'address' => $address,
            'account' => $account,
            'name' => $web3_token_info['name'],
            'decimals' => $web3_token_info['decimals'],
            'symbol' => $web3_token_info['symbol'],
            'image' => $image,
            'introduction' => $introduction
        ];
        if (TokenApplyModel::add($data)) {
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 概览
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @return \think\response\Json
     */
    public function overview($chainid = '', $address = '')
    {
        $chainid = trim($chainid);
        $address = trim($address);
        if (empty($chainid) || empty($address) || preg_match('/^0x[a-fA-F0-9]{40}$/', $address) < 1) {
            return $this->json(400, 'Parameter error');
        }
        $chain_user_info = ChainUserModel::getByChainid($chainid);
        if ($chain_user_info) {
            $web3_token_info = Web3Service::getTokenInfo($chain_user_info['rpc_url'], $address);
            return $this->json(200, 'Success', $web3_token_info);
        }
        return $this->json(200, 'No data');
    }
}
