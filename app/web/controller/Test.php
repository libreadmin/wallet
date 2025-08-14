<?php
/**
 * 测试
 */
namespace app\web\controller;

//use app\job\model\AccountModel;
//use app\job\model\RpcModel;
use Web3\Web3;
use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;
//use app\common\model\TransactionModel;
//use think\facade\Cache;
//use think\facade\Queue;
//use app\common\service\Web3Service;
use app\common\service\web3\Web3Callback;
use app\common\service\Web3Service;
use app\job\model\AccountModel;
use app\job\model\ChainModel;
use app\job\model\TransactionModel;
use think\facade\Cache;
use think\facade\Queue;
use app\common\service\OklinkService;

class Test extends BaseController
{
    
    public function summary()
    {
        $res = OklinkService::summary();
        print_r($res);
        exit;
    }

    public function getAddressBalance()
    {
        $res = OklinkService::getAddressBalance('bsc', '0xf58d30d3df49f7a0b5f0f23eccfd6e754afa4e9f');
        print_r($res);
        exit;
    }

    public function getMarketPrice()
    {
        $res = OklinkService::getMarketPrice('56', '');
        print_r($res);
        exit;
    }

    public function getHistoryPrice()
    {
        $res = OklinkService::getHistoryPrice('56', '');
        print_r($res);
        exit;
    }

    public function getTransaction()
    {
        $res = OklinkService::getTransaction('bsc', '0xf58d30d3df49f7a0b5f0f23eccfd6e754afa4e9f');
        print_r($res);
        exit;
    }

    public function getInternalTransaction()
    {
        $res = OklinkService::getInternalTransaction('bsc', '0xf58d30d3df49f7a0b5f0f23eccfd6e754afa4e9f');
        print_r($res);
        exit;
    }

    public function getTokenTransaction()
    {
        $res = OklinkService::getTokenTransaction('bsc', '0xf58d30d3df49f7a0b5f0f23eccfd6e754afa4e9f');
        print_r($res);
        exit;
    }

    public function getNormalTransaction()
    {
        $res = OklinkService::getNormalTransaction('bsc', '0xf58d30d3df49f7a0b5f0f23eccfd6e754afa4e9f');
        print_r($res);
        exit;
    }

    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function rpcblock()
    {
        $rpc_list = RpcModel::getAll();
        foreach ($rpc_list as $rpc_info) {
            $block_number = Web3Service::getBlockNumber($rpc_info['rpc_url']);
            print_r($block_number);print_r('===');
//            if ($block_number && $block_number != $rpc_info['block_height']) {
//                RpcModel::updateBlockHeight($rpc_info['id'], $block_number);
//            }
        }
//        $job_handler_name = 'app\job\Block';
//        $job_queue_name = 'JobQueue';
//        $job_data = ['mode' => 'syncblockNumber'];
//        Queue::later(2, $job_handler_name, $job_data, $job_queue_name);
        exit;
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function t()
    {
        $rpc_url = 'https://bsc-dataseed3.ninicoin.io';
        $Web3Callback = new Web3Callback;
        $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
        $eth = $web3->eth;
        $eth->getTransactionByHash('0x987cdf32a55ea6914384b5ca629d400a300b3712de854757225ae60acc2c6d08', $Web3Callback);
        print_r($Web3Callback);
        exit;
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function r()
    {
        $rpc_url = 'https://bsc-dataseed3.ninicoin.io';
        $Web3Callback = new Web3Callback;
        $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
        $eth = $web3->eth;
        $eth->getTransactionReceipt('0x1c4772e6e89ec6c048e8d0506c7d6592cfe196404374835734f5282cae78057d', $Web3Callback);
        $a = json_decode(json_encode($Web3Callback->result), true);
        print_r($a);
        exit;
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function b()
    {
        $rpc_url = 'https://node.smt.college';
        $Web3Callback = new Web3Callback;
        $web3 = new Web3(new HttpProvider(new HttpRequestManager($rpc_url, 60)));
        $eth = $web3->eth;
        for($i = 397480; $i < 397535; $i++) {
            $eth->getBlockByNumber($i, true, $Web3Callback);
                print_r($Web3Callback);
            // if ($Web3Callback->result->transactions) {
            //     print_r($Web3Callback);
            // }
        }
        // $eth->getBlockByNumber(397480, true, $Web3Callback);
        // $eth->getBlockByNumber(397535, true, $Web3Callback);
        // print_r($Web3Callback);
        exit;
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function block()
    {
        $rpc_url = 'https://node.libremainnet.com';
        $address = '0x6b740A5b2Ebd3E32172852dC31D6E0Cb0D234Ea4';
        $b = Web3Service::getTokenInfo($rpc_url, $address);
        print_r($b);exit;
        $a = Web3Service::getBlockNumber($rpc_url);
        print_r($a);
        exit;
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function saokuai()
    {
        $chainid = '56';

        Cache::set('syncBlockNumber:chainid:' . $chainid, 33201500);
        // print_r(Cache::get('syncBlockNumber:chainid:' . $chainid));
        $chain_info = ChainModel::getDetailByChainid($chainid);
        if (!$chain_info) {
            exit('fail: chainid is wrong');
        }
        $start_block_number = Cache::handler()->get('syncBlockNumber:chainid:' . $chainid);
        if (!$start_block_number) {
            $start_block_number = 0;
        }
        $end_block_number = $start_block_number + 10;
        $block = Web3Service::scanBlock($chainid, $chain_info['rpc_url'], $start_block_number, $end_block_number);
        if ($block === true) {
            $job_handler_name = 'app\job\Transaction';
            $job_queue_name = 'JobQueue';
            $job_data = ['mode' => 'syncBlock', 'chainid' => $chainid];
            Queue::later(30, $job_handler_name, $job_data, $job_queue_name);
            exit('success: no more');
        } elseif ($block && is_array($block)) {
            if ($block['list']) {
                foreach ($block['list'] as $text) {
                    Cache::handler()->rPush('syncTransaction', $text);
                }
            }
            Cache::handler()->set('syncBlockNumber:chainid:' . $chainid, $block['end_block_number'] + 1);
            $job_handler_name = 'app\job\Transaction';
            $job_queue_name = 'JobQueue';
            $job_data = ['mode' => 'syncBlock', 'chainid' => $chainid];
            $res = Queue::later(1, $job_handler_name, $job_data, $job_queue_name);
            if ($res) {
                exit('success: wait go on');
            }
        }
        exit('end');
    }
    /**
     * 存交易记录
     * @return \think\response\Json
     */
    public function tongbu()
    {
        $list = [];
        $transactions_item = [];
        for ($i = 0; $i < 20; $i++) {
            $transactions = Cache::handler()->lPop('syncTransaction');
            if ($transactions) {
                $transactions = json_decode($transactions, true);
                $transactions_item[$transactions['rpc_url']][] = $transactions;
            }
        }
        if (empty($transactions_item)) {
            $job_handler_name = 'app\job\Transaction';
            $job_queue_name = 'JobQueue';
            $job_data = ['mode' => 'syncTransaction'];
            Queue::later(30, $job_handler_name, $job_data, $job_queue_name);
            exit('success: no more');
        }
        foreach ($transactions_item as $transactions_key => $transactions_list) {
            $chain_info = ChainModel::getDetailByChainid($transactions_list[0]['chainid']);
            if ($chain_info) {
                $all_account = [];
                if (!$chain_info['is_save']) {
                    $all_account = AccountModel::getAllAccount();
                    $all_account = array_flip($all_account);
                }
                $transactions_hash = array_column($transactions_list, 'hash');
                $receipt_item = Web3Service::syncTransactionReceipt($transactions_key, $transactions_hash);
                foreach ($transactions_list as $transactions_info) {
                    $receipt_info = $receipt_item[$transactions_info['hash']];
                    if ($receipt_info) {
                        $result_receipt = json_decode($receipt_info);
                        $result_transactions = json_decode($transactions_info['transactions_json']);
                        $from = strtolower($result_transactions->from);
                        $to = strtolower($result_transactions->to);
                        $contract_to = '';
                        $contract_value = '';
                        $address = '';
                        $type = $result_transactions->input == '0x' ? 1 : 2;
                        if ($type == 2 && !empty($result_receipt->logs) && !empty($result_receipt->logs[0]->topics)) {
                            if ($result_receipt->logs[0]->topics[0] == '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef') {
                                if (count($result_receipt->logs[0]->topics) && isset($result_receipt->logs[0]->topics[2])) {
                                    $contract_to = '0x' . substr($result_receipt->logs[0]->topics[2], 26);
                                    $contract_value = $result_receipt->logs[0]->data;
                                }
                                $address = $result_receipt->logs[0]->address;
                            }
                        } else {
                            $type = 1;
                        }
                        if ($chain_info['is_save'] || array_key_exists($from, $all_account) || array_key_exists($to, $all_account) || (array_key_exists($contract_to, $all_account) && $contract_to != '')) {
                            $list[] = [
                                'chainid' => $transactions_info['chainid'],
                                'rpc_url' => $transactions_info['rpc_url'],
                                'address' => $address,
                                'type' => $type,
                                'status' => $result_receipt->status,
                                'hash' => $result_transactions->hash,
                                'block_hash' => $result_transactions->blockHash,
                                'block_number' => $result_transactions->blockNumber,
                                'from' => $from,
                                'to' => $to,
                                'contract_to' => $contract_to,
                                'value' => $result_transactions->value,
                                'contract_value' => $contract_value,
                                'gas' => $result_transactions->gas,
                                'gas_price' => $result_transactions->gasPrice,
                                'timestamp' => $transactions_info['timestamp'],
                                //                        'image' => '',
                                //                        'symbol' => $token_info['symbol'] ?? '',
                                //                        'decimals' => $token_info['decimals'] ?? '',
                                // 'block_json' => json_encode($result_block),
                                'transaction_json' => $transactions_info['transactions_json'],
                                'receipt_json' => $receipt_info
                            ];
                        }
                    } else {
                        Cache::handler()->rPush('syncTransactionFail', json_encode($transactions_info));
                    }
                }
            }
        }
        if ($list) {
            $num = TransactionModel::addAll($list);
            if (empty($num)) {
                foreach ($list as $info) {
                    Cache::handler()->rPush('syncTransactionFail', json_encode([
                        'chainid' => $info['chainid'],
                        'rpc_url' => $info['rpc_url'],
                        'timestamp' => $info['timestamp'],
                        'hash' => $info['hash'],
                        'transactions_json' => $info['transactions_json']
                    ]));
                }
                exit('fail: save fail');
            }
        }
        $job_handler_name = 'app\job\Transaction';
        $job_queue_name = 'JobQueue';
        $job_data = ['mode' => 'syncTransaction'];
        $res = Queue::later(1, $job_handler_name, $job_data, $job_queue_name);
        if ($res) {
            exit('success: wait go on');
        }
        exit('end');
    }
}
