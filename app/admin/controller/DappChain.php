<?php
/**
 * DAPP浏览器链
 */
namespace app\admin\controller;

use app\admin\model\DappChainModel;

class DappChain extends BaseController
{
    /**
     * 列表
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function all($keywords = '')
    {
        $post_data = $this->request->post();
        $dapp_chain_list = DappChainModel::getAll($post_data);
        return $this->json(200, 'Success', $dapp_chain_list);
    }
    /**
     * 添加
     * @param string $chainid 链ID
     * @param string $name 名称
     * @param string $image_color 彩色图标
     * @param string $image_grey 灰色图标
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($chainid = '', $name = '', $image_color = '', $image_grey = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappChainValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappChainModel::isExist(['chainid' => $chainid])) {
            return $this->json(400, '该链ID已存在');
        }
        $post_data = $this->request->post();
        if (DappChainModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id DAPP浏览器链ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $dapp_chain_info = DappChainModel::getInfo($id);
        return $this->json(200, 'Success', $dapp_chain_info);
    }
    /**
     * 编辑
     * @param int $id DAPP浏览器链ID
     * @param string $chainid 链ID
     * @param string $name 名称
     * @param string $image_color 彩色图标
     * @param string $image_grey 灰色图标
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $chainid = '', $name = '', $image_color = '', $image_grey = '', $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappChainValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappChainModel::isExist(['chainid' => $chainid], $id)) {
            return $this->json(400, '该链ID已存在');
        }
        $dapp_chain_info = DappChainModel::detail($id, 'id');
        if (empty($dapp_chain_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (DappChainModel::submitEdit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id DAPP浏览器链ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappChainValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $dapp_chain_info = DappChainModel::detail($id, 'id');
        if (empty($dapp_chain_info)) {
            return $this->json(400, '未查到数据');
        }
        if (DappChainModel::submitDel($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
