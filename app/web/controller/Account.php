<?php
/**
 * 钱包
 */
namespace app\web\controller;

use app\web\model\AccountModel;
use app\web\model\ChainUserModel;
use app\web\model\SettingModel;
use app\web\model\TokenModel;
use app\web\service\EthService;
use app\common\service\Web3Service;
use app\common\service\EthApiService;

class Account extends BaseController
{
    /**
     * 存钱包
     * @param string $account 钱包地址
     * @return \think\response\Json
     */
    public function saveAccount($account = '')
    {
        $account = trim($account);
        if (empty($account)) {
            return $this->json(400, 'Parameter error');
        }
        if (AccountModel::saveAccount($this->request->user['id'], $account)) {
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 改钱包名称
     * @param string $account 钱包地址
     * @param string $name 名称
     * @return \think\response\Json
     */
    public function changeName($account = '', $name = '')
    {
        $account = trim($account);
        $name = trim($name);
        if (empty($account) || empty($name)) {
            return $this->json(400, 'Parameter error');
        }
        if (AccountModel::saveAccount($this->request->user['id'], $account)) {
            return $this->json(200, 'Success');
        } else {
            return $this->json(400, 'Fail');
        }
    }
    /**
     * 钱包资产
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $address 合约地址，多个用逗号
     * @param string $account 账户钱包地址
     * @param string $currency 货币，cny人民币，usd美元，krw韩元，jpy日元
     * @return \think\response\Json
     */
    public function asset($chainid = '', $rpc_url = '', $address = '', $account = '', $currency = '')
    {

        $chainid = trim($chainid);
        $rpc_url = trim($rpc_url);
	//$rpc_url='http://13.212.143.38:8545';
        $account = trim($account);
        $currency = strtolower(trim($currency));
        if (empty($chainid) || empty($rpc_url) || empty($account) || empty($currency)) {
            return $this->json(400, 'Parameter error');
        }
        $currency_setting_info = SettingModel::getItem('currency');
        $currency_rate = $currency_setting_info[$currency] ?? 0;
        $price_address = str_replace($account, '', $address);
        $price_token_list = EthService::getPriceByAddress($chainid, $price_address);
        $price_token_item = array_column($price_token_list, 'price', 'address');
        $address = explode(',', $address);
        $address = array_flip(array_flip($address));
        $token_list = Web3Service::getAllContractBalance($rpc_url, $address, $account);
        if ($token_list) {
            $coin_list = TokenModel::getListByChainidAndAddress($chainid, $address);
            $coin_item = array_column($coin_list, 'image', 'address');
            foreach ($token_list as &$token_info) {
                $token_info['price'] = $price_token_item[$token_info['address']] ?? 0;
                $token_info['currency_rate'] = $currency_rate;
                $token_info['image'] = $coin_item[$token_info['address']] ?? '';
                $token_info['chainid'] = $chainid;
            }
        }
        $chain_user_info = ChainUserModel::getByChainid($chainid);
        $balance = Web3Service::getBalance($rpc_url, $account);
        $native_token_info = EthApiService::getNativeTokenInfo($chainid);
        $price = $price_token_item[''] ?? 0; 
        if ($chainid == '888888') {

            $url = "http://api.libremainnet.com/market/symbol-thumb";
            // 初始化 cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                return $this->renderError('访问出错');
            }
            curl_close($ch);
            $res_li = json_decode($response, true);
            foreach ($res_li as $v) {
                if ($v['symbol'] == 'LIBRE/USDT') {
                    $price = $v['close'];
                }
            }
        }
        $token_list[] = [
            'chainid' => $chain_user_info['chainid'] ?? $chainid,
            'address' => $account,
            'name' => $chain_user_info['token_name'] ?? ($native_token_info['name'] ?? ''),
            'symbol' => $chain_user_info['symbol'] ?? ($native_token_info['symbol'] ?? ''),
            'decimals' => $chain_user_info['decimals'] ?? ($native_token_info['decimals'] ?? '18'),
            'balance' => $balance ?: '0',
            'price' => (float)formatAmount($price, 10),
            'currency_rate' => $currency_rate,
            'image' => $chain_user_info['token_image'] ?? ''
        ];
        return $this->json(200, 'Success', [
            'token' => $token_list
        ]);
    }
}
