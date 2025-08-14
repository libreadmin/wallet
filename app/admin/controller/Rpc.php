<?php
/**
 * RPC地址
 */
namespace app\admin\controller;

use app\admin\model\RpcModel;
use app\admin\model\ChainModel;

class Rpc extends BaseController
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
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $chainid = '', $keywords = '')
    {
        $post_data = $this->request->post();
        $rpc_list = RpcModel::getList($page, $post_data);
        return $this->json(200, 'Success', $rpc_list);
    }
    /**
     * 添加
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $name 名称
     * @param int $is_default 是否默认，0否，1是
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($chainid = '', $rpc_url = '', $name = '', $is_default = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'RpcValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        if (RpcModel::submitAdd($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id RPC地址ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $rpc_info = RpcModel::getInfo($id);
        return $this->json(200, 'Success', $rpc_info);
    }
    /**
     * 编辑
     * @param int $id RPC地址ID
     * @param string $chainid 链ID
     * @param string $rpc_url RPC地址
     * @param string $name 名称
     * @param int $is_default 是否默认，0否，1是
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $chainid = '', $rpc_url = '', $name = '', $is_default = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'RpcValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $rpc_info = RpcModel::detail($id, 'id, is_default');
        if (empty($rpc_info)) {
            return $this->json(400, '未查到数据');
        }
        if ($rpc_info['is_default'] == '1' && $is_default == '0') {
            return $this->json(400, '必须保留一个默认RPC地址');
        }
        $post_data = $this->request->post();
        if (RpcModel::submitEdit($post_data, $rpc_info['is_default'])) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id RPC地址ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'RpcValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $rpc_info = RpcModel::detail($id, 'id, is_default');
        if (empty($rpc_info)) {
            return $this->json(400, '未查到数据');
        }
        if ($rpc_info['is_default'] == '1') {
            return $this->json(400, '必须保留一个默认RPC地址');
        }
        if (RpcModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
