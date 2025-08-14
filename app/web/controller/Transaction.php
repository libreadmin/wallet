<?php
/**
 * 交易
 */
namespace app\web\controller;

use app\web\model\TransactionModel;
use app\web\model\ChainUserModel;
use app\common\service\Web3Service;
use think\facade\Cache;

class Transaction extends BaseController
{
    /**
     * 历史记录
     * @param string $account 账户钱包地址
     * @return \think\response\Json
     */
    public function getAllHistory($account = '')
    {
        $account = trim($account);
        if (empty($account)) {
            return $this->json(200, 'Success', [
                'history' => []
            ]);
        }
        $transaction_list = TransactionModel::getAllHistoryByAccount($account);
        return $this->json(200, 'Success', [
            'history' => $transaction_list
        ]);
    }
    /**
     * 交易日志
     * @param string $chainid 链ID
     * @param string $address 合约地址
     * @param string $account 账户钱包地址
     * @return \think\response\Json
     */
    public function getLog($chainid = '', $address = '', $account = '')
    {
        $chainid = trim($chainid);
        $account = trim($account);
        if (empty($chainid) || empty($account)) {
            return $this->json(200, 'Success', [
                'log' => []
            ]);
        }
        $account = strtolower($account);
        $transaction_list = TransactionModel::getAllByAccount($chainid, $address, $account);
        return $this->json(200, 'Success', [
            'log' => $transaction_list
        ]);
    }
    /**
     * 交易记录详情
     * @param string $chainid 链ID
     * @param string $hash 交易哈希
     * @param string $log_index log序号
     * @return \think\response\Json
     */
    public function detail($chainid = '', $hash = '', $log_index = '')
    {
        $chainid = trim($chainid);
        $hash = trim($hash);
        if (empty($chainid) || empty($hash)) {
            return $this->json(400, 'Parameter error');
        }
        Cache::delete('transactionHash|' . $hash . '|' . $chainid);
        $transaction_info = Cache::get('transactionHash|' . $hash . '|' . $chainid);
        if (!$transaction_info) {
            $transaction_info = TransactionModel::getDetail($chainid, $hash, $log_index);
        }
        Cache::set('transactionHash|' . $hash . '|' . $chainid, $transaction_info, 3600 * 24 * 30);
        return $this->json(200, 'Success', $transaction_info);
    }
    /**
     * 获取收据
     * @param string $chainid 链ID
     * @param string $hash 交易哈希
     * @return \think\response\Json
     */
    public function getReceipt($chainid = '', $hash = '')
    {
        $chainid = trim($chainid);
        $hash = trim($hash);
        if (empty($chainid) || empty($hash)) {
            return $this->json(400, 'Parameter error');
        }
        $rpc_url = ChainUserModel::getRpcUrlByChainid($chainid);
        if (!$rpc_url) {
            return $this->json(400, 'Not found the ChainId');
        }
        $receipt_info = Web3Service::getTransactionReceipt($rpc_url, $hash);
        if ($receipt_info) {
            $data = [
                'hash' => $receipt_info['transactionHash'],
                'status' => hexdec($receipt_info['status']),
                'gas' => hexdec($receipt_info['gasUsed']),
                'gas_price' => hexdec($receipt_info['effectiveGasPrice'])
            ];
            return $this->json(200, 'Success', $data);
        } else {
            return $this->json(400, 'Not found the Hash');
        }
    }
    /**
     * 检验hash执行状态
     * @param string $chainid 链ID
     * @param string $hash 交易哈希
     * @return \think\response\Json
     */
    public function checkStatus($chainid = '', $hash = '')
    {
        $chainid = trim($chainid);
        $hash = trim($hash);
        if (empty($chainid) || empty($hash)) {
            return $this->json(400, 'Parameter error');
        }
        $transaction_info = TransactionModel::getHashStatus($chainid, $hash);
        return $this->json(200, 'Success', $transaction_info);
    }
}
