<?php
/**
 * 代币
 */
namespace app\job\controller;

use app\job\model\TransactionModel;
use app\job\model\TokenModel;
use app\job\model\ChainUserModel;
use app\common\service\Web3Service;
use think\facade\Cache;

class Token
{
    /**
     * 同步代币
     * @param
     * @return \think\response\Json
     */
    public function sync()
    {
        $token_transaction_id = Cache::get('token_transaction_id', 0);
        $transaction_list = TransactionModel::getAddressGroupListFromId($token_transaction_id);
        $chainid_item = array_column($transaction_list, 'chainid');
        $chainid_item = array_values(array_flip(array_flip($chainid_item)));
        $chain_list = ChainUserModel::getAllByChainid($chainid_item);
        $chain_item = array_column($chain_list, 'rpc_url', 'chainid');
        foreach ($transaction_list as $transaction_info) {
            $is_exist_token = TokenModel::checkByChainidAndAddress($transaction_info['chainid'], $transaction_info['address']);
            if (!$is_exist_token) {
                $rpc_url = $chain_item[$transaction_info['chainid']] ?? '';
                if ($rpc_url) {
                    $token_info = Web3Service::getTokenInfo($rpc_url, $transaction_info['address']);
                    if ($token_info) {
                        TokenModel::addSave($transaction_info['chainid'], $transaction_info['address'], $token_info['name'], $token_info['symbol'], $token_info['decimals']);
                    }
                }
            }
        }
        $id_item = array_column($transaction_list, 'id');
        $max_id = $id_item ? max($id_item) : $token_transaction_id;
        Cache::set('token_transaction_id', $max_id);
        echo 'success';
        exit;
    }
}
