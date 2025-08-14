<?php
/**
 * 回调
 */
namespace app\common\service\web3;

class Web3Callback
{
    /**
     * 错误
     * @var
     */
    public $error;
    /**
     * 返回值
     * @var
     */
    public $result;
    /**
     * invoke
     * @param object $error 错误
     * @param object $result 返回结果
     * @return void
     */
    public function __invoke($error, $result)
    {
        if ($error) {
            $this->error = $error;
        }
        $this->result = $result;
    }
}
