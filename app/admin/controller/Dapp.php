<?php
/**
 * DAPP浏览器
 */
namespace app\admin\controller;

use app\admin\model\DappModel;
use app\admin\model\DappTypeModel;
use app\admin\model\DappChainModel;

class Dapp extends BaseController
{
    /**
     * 搜索用基本信息
     * @param
     * @return \think\response\Json
     */
    public function search_base()
    {
        $data = [
            'type' => DappTypeModel::getOption(),
            'chain' => DappChainModel::getOption()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 列表
     * @param int $page 页码
     * @param int $type 类型
     * @param int $chainid 链ID
     * @param int $is_recommend 是否推荐，0否，1是
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $type = 0, $chainid = 0, $is_recommend = 0, $keywords = '')
    {
        $post_data = $this->request->post();
        $dapp_list = DappModel::getList($page, $post_data);
        return $this->json(200, 'Success', $dapp_list);
    }
    /**
     * 保存用基本信息
     * @param
     * @return \think\response\Json
     */
    public function save_base()
    {
        $data = [
            'type' => DappTypeModel::getOption(),
            'chain' => DappChainModel::getOption()
        ];
        foreach ($data['type'] as &$type) {
            $type['id'] = (string)$type['id'];
        }
        return $this->json(200, 'Success', $data);
    }
    /**
     * 添加
     * @param array $type 类型
     * @param array $chainid 链ID
     * @param string $image 图片
     * @param string $name_cn 名称
     * @param string $name_en 名称
     * @param string $name_kor 名称
     * @param string $name_jp 名称
     * @param string $name_cht 名称
     * @param string $description_cn 描述
     * @param string $description_en 描述
     * @param string $description_kor 描述
     * @param string $description_jp 描述
     * @param string $description_cht 描述
     * @param string $url 地址
     * @param string $twitter Twitter账号
     * @param string $telegram Telegram账号
     * @param string $discord Discord账号
     * @param int $is_recommend 是否推荐
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function add($type = [], $chainid = [], $image = '', $name_cn = '', $name_en = '', $name_kor = '', $name_jp = '', $name_cht = '', $description_cn = '', $description_en = '', $description_kor = '', $description_jp = '', $description_cht = '', $url = '', $twitter = '', $telegram = '', $discord = '', $is_recommend = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappModel::isExist(['url' => $url])) {
            return $this->json(400, '该DAPP已存在');
        }
        $post_data = $this->request->post();
        $post_data['admin_id'] = $this->request->admin['id'];
        if (DappModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取详情
     * @param int $id DAPP浏览器ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        $dapp_info = DappModel::getInfo($id);
        return $this->json(200, 'Success', $dapp_info);
    }
    /**
     * 编辑
     * @param int $id DAPP浏览器ID
     * @param array $type 类型
     * @param array $chainid 链ID
     * @param string $image 图片
     * @param string $name_cn 名称
     * @param string $name_en 名称
     * @param string $name_kor 名称
     * @param string $name_jp 名称
     * @param string $name_cht 名称
     * @param string $description_cn 描述
     * @param string $description_en 描述
     * @param string $description_kor 描述
     * @param string $description_jp 描述
     * @param string $description_cht 描述
     * @param string $url 地址
     * @param string $twitter Twitter账号
     * @param string $telegram Telegram账号
     * @param string $discord Discord账号
     * @param int $is_recommend 是否推荐
     * @param int $sort 排序
     * @return \think\response\Json
     */
    public function edit($id = 0, $type = [], $chainid = [], $image = '', $name_cn = '', $name_en = '', $name_kor = '', $name_jp = '', $name_cht = '', $description_cn = '', $description_en = '', $description_kor = '', $description_jp = '', $description_cht = '', $url = '', $twitter = '', $telegram = '', $discord = '', $is_recommend = 0, $sort = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        if (DappModel::isExist(['url' => $url], $id)) {
            return $this->json(400, '该DAPP已存在');
        }
        $dapp_info = DappModel::detail($id, 'id');
        if (empty($dapp_info)) {
            return $this->json(400, '未查到数据');
        }
        $post_data = $this->request->post();
        if (DappModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '未编辑');
        }
    }
    /**
     * 删除
     * @param int $id DAPP浏览器ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'DappValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $dapp_info = DappModel::detail($id, 'id');
        if (empty($dapp_info)) {
            return $this->json(400, '未查到数据');
        }
        if (DappModel::del($id)) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
