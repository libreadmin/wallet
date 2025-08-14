<?php
/**
 * 版本更新
 */
namespace app\admin\controller;

use app\admin\model\VersionModel;

class Version extends BaseController
{
    /**
     * 列表
     * @param int $page 页码
     * @param int $type 类型，1安卓，2iOS
     * @param int $is_force 是否强制更新，0否，1是
     * @param string $version_name 版本名称
     * @param string $version_code 版本号
     * @return \think\response\Json
     */
    public function list($page = 1, $type = 0, $is_force = 0, $version_name = '', $version_code = '')
    {
        $post_data = $this->request->post();
        $version_list = VersionModel::getList($page, $post_data);
        return $this->json(200, 'Success', $version_list);
    }
    /**
     * 详情
     * @param string $id 版本ID
     * @return \think\response\Json
     */
    public function detail($id = '')
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $version_info = VersionModel::getDetail($id);
        if ($version_info) {
            return $this->json(200, 'Success', $version_info);
        }
        return $this->json(400, '未查到数据');
    }
    /**
     * 创建
     * @param int $type 类型，1安卓，2iOS
     * @param int $is_force 是否强制更新，0否，1是
     * @param string $version_name 版本名称
     * @param string $version_code 版本号
     * @param string $url 地址
     * @param string $title_cn 更新标题（中文）
     * @param string $title_en 更新标题（英文）
     * @param string $title_kor 更新标题（韩文）
     * @param string $title_jp 更新标题（日文）
     * @param string $title_cht 更新标题（繁体）
     * @param string $content_cn 更新内容（中文）
     * @param string $content_en 更新内容（英文）
     * @param string $content_kor 更新内容（韩文）
     * @param string $content_jp 更新内容（日文）
     * @param string $content_cht 更新内容（繁体）
     * @return \think\response\Json
     */
    public function add($type = 0, $is_force = 0, $version_name = '', $version_code = '', $url = '', $title_cn = '', $title_en = '', $title_kor = '', $title_jp = '', $title_cht = '', $content_cn = '', $content_en = '', $content_kor = '', $content_jp = '', $content_cht = '')
    {
        $validate = $this->validate($this->request->post(), 'VersionValidate.add');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        if (VersionModel::add($post_data)) {
            return $this->json(200, '创建成功');
        } else {
            return $this->json(400, '创建失败');
        }
    }
    /**
     * 获取编辑用详情
     * @param int $id 版本ID
     * @return \think\response\Json
     */
    public function info($id = 0)
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $version_info = VersionModel::getInfo($id);
        if ($version_info) {
            return $this->json(200, 'Success', $version_info);
        }
        return $this->json(400, '未查到数据');
    }
    /**
     * 编辑
     * @param int $id 版本ID
     * @param int $type 类型，1安卓，2iOS
     * @param int $is_force 是否强制更新，0否，1是
     * @param string $version_name 版本名称
     * @param string $version_code 版本号
     * @param string $url 地址
     * @param string $title_cn 更新标题（中文）
     * @param string $title_en 更新标题（英文）
     * @param string $title_kor 更新标题（韩文）
     * @param string $title_jp 更新标题（日文）
     * @param string $title_cht 更新标题（繁体）
     * @param string $content_cn 更新内容（中文）
     * @param string $content_en 更新内容（英文）
     * @param string $content_kor 更新内容（韩文）
     * @param string $content_jp 更新内容（日文）
     * @param string $content_cht 更新内容（繁体）
     * @return \think\response\Json
     */
    public function edit($id = 0, $type = 0, $is_force = 0, $version_name = '', $version_code = '', $url = '',  $title_cn = '', $title_en = '', $title_kor = '', $title_jp = '', $title_cht = '', $content_cn = '', $content_en = '', $content_kor = '', $content_jp = '', $content_cht = '')
    {
        $validate = $this->validate($this->request->post(), 'VersionValidate.edit');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $post_data = $this->request->post();
        if (VersionModel::edit($post_data)) {
            return $this->json(200, '编辑成功');
        } else {
            return $this->json(400, '编辑失败');
        }
    }
    /**
     * 删除
     * @param int $id 版本ID
     * @return \think\response\Json
     */
    public function del($id = 0)
    {
        $validate = $this->validate($this->request->post(), 'VersionValidate.del');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $version_info = VersionModel::detail($id, 'id, type');
        if (!$version_info) {
            return $this->json(400, '未查到该数据');
        }
        if (VersionModel::delByIdAndType($version_info['id'], $version_info['type'])) {
            return $this->json(200, '删除成功');
        } else {
            return $this->json(400, '删除失败');
        }
    }
}
