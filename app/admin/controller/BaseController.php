<?php
declare (strict_types = 1);
namespace app\admin\controller;
use think\App;
use think\Validate;
/**
 * 控制器基础类
 */
class BaseController{
    /**
     * Request实例
     * @var \think\Request
     */
    protected $request;
    /**
     * 应用实例
     * @var \think\App
     */
    protected $app;
    /**
     * 是否批量验证
     * @var bool
     */
    protected $batchValidate = false;
    /**
     * 控制器中间件
     * @var array
     */
    protected $middleware = ['LoginCheck', 'AccessAllow'];
    /**
     * 构造方法
     * @param App $app 应用对象
     * @return
     */
    public function __construct(App $app){
        $this->app = $app;
        $this->request = $this->app->request;
        $this->initialize();
    }
    /**
     * 初始化
     * @param
     * @return
     */
    protected function initialize(){
    }
    /**
     * 验证数据
     * @param array $data 数据
     * @param string|array $validate 验证器名或者验证规则数组
     * @param array $message 提示信息
     * @param bool $batch 是否批量验证
     * @return array|string|true
     */
    protected function validate(array $data, $validate, array $message = [], bool $batch = false){
        if(is_array($validate)){
            $v = new Validate();
            $v->rule($validate);
        }else{
            if(strpos($validate, '.')){
                [$validate, $scene] = explode('.', $validate);
            }
            $class = false !== strpos($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
            $v = new $class();
            if(!empty($scene)){
                $v->scene($scene);
            }
        }
        $v->message($message);
        if($batch || $this->batchValidate){
            $v->batch(true);
        }
        if($v->check($data) === false){
            return $v->getError();
        }
        return true;
    }
    /**
     * JSONP返回数据
     * @param string $code 编码
     * @param string $message 提示信息
     * @param array|null $data 返回数组
     * @return \think\response\Jsonp
     */
    protected function jsonp($code, $message = '', $data = null)
    {
        $result = [
            'code' => $code,
            'msg' => $message ?: 'success',
            'data' => $data
        ];
        return jsonp($result);
    }
    /**
     * JSON返回数据
     * @param string $code 编码
     * @param string $message 提示信息
     * @param array|null $data 返回数组
     * @return \think\response\Json
     */
    protected function json($code, $message = '', $data = null)
    {
        $result = [
            'code' => $code,
            'msg' => $message ?: 'success',
            'data' => $data
        ];
        return json($result);
    }
}
