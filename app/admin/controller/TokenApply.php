<?php
/**
 * 代币上币
 */
namespace app\admin\controller;

use app\admin\model\TokenApplyModel;
use app\admin\model\ChainUserModel;

class TokenApply extends BaseController
{
    /**
     * 搜索用基本信息
     * @param
     * @return \think\response\Json
     */
    public function search_base()
    {
        $data = [
            'chain' => ChainUserModel::getOption()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 列表
     * @param int $page 页码
     * @param int $status 状态，pending待审，success通过，fail驳回
     * @param int|string $chainid 链ID
     * @param string $keywords 搜索关键词
     * @return \think\response\Json
     */
    public function list($page = 1, $status = '', $chainid = '', $keywords = '')
    {
        $post_data = $this->request->post();
        $apply_list = TokenApplyModel::getList($page, $post_data);
        return $this->json(200, 'Success', $apply_list);
    }
    /**
     * 详情
     * @param int $id 申请ID
     * @return \think\response\Json
     */
    public function detail($id = 0)
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $apply_info = TokenApplyModel::getDetail($id);
        if ($apply_info) {
            return $this->json(200, 'success', $apply_info);
        }
        return $this->json(400, '未查到数据');
    }
    /**
     * 获取成功次数
     * @param int $id 申请ID
     * @return \think\response\Json
     */
    public function success_num($id = 0)
    {
        if (empty($id)) {
            return $this->json(400, '参数错误');
        }
        $apply_info = TokenApplyModel::getDetail($id);
        if ($apply_info) {
            $success_num = TokenApplyModel::getSuccessNum($apply_info['chainid'], $apply_info['address'], 1, time());
        }
        return $this->json(200, 'success', [
            'success_num' => $success_num ?? 0
        ]);
    }
    /**
     * 状态
     * @param int $id ID
     * @param int $status 状态，1通过，2驳回
     * @param string $fail_cause 驳回原因
     * @param int $is_top 是否热门，0否，1是
     * @return \think\response\Json
     */
    public function verify($id = 0, $status = 0, $fail_cause = '', $is_top = 0)
    {
        $validate = $this->validate($this->request->post(), 'TokenApplyValidate.verify');
        if ($validate !== true) {
            return $this->json(400, $validate);
        }
        $apply_info = TokenApplyModel::detail($id, 'status');
        if (!$apply_info) {
            return $this->json(200, '未查到数据');
        }
        if ($apply_info['status']['value'] != '0') {
            return $this->json(200, '已审核过的不能再次审核');
        }
        if ($status == '1') {
            if (TokenApplyModel::success($id, $is_top)) {
                return $this->json(200, '通过成功');
            }
        } elseif ($status == '2') {
            if (TokenApplyModel::fail($id, $fail_cause)) {
                return $this->json(200, '驳回成功');
            }
        }
        return $this->json(400, '审核失败');
    }
}
