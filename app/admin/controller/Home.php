<?php
/**
 * 控制台
 */
namespace app\admin\controller;

use app\admin\model\UserModel;
use app\admin\model\WorkerModel;
use app\admin\model\OwnerModel;
use app\admin\model\CompanyModel;
use app\admin\model\AuthPersonalModel;
use app\admin\model\AuthWorkerModel;
use app\admin\model\AuthOwnerModel;
use app\admin\model\AuthCompanyModel;
use app\admin\model\ServiceModel;
use app\admin\model\GoodsModel;
use app\admin\model\JobModel;
use app\admin\model\WuyeServiceModel;
use think\facade\Cache;

class Home extends BaseController
{
    /**
     * 显示
     * @param
     * @return \think\response\Json
     */
    public function show()
    {
        $data = [
            'user_num' => UserModel::num(),
            'worker_num' => WorkerModel::num(),
            'owner_num' => OwnerModel::num(),
            'company_num' => CompanyModel::num(),
            'auth_user_num' => AuthPersonalModel::num(['status' => 'pending']),
            'auth_worker_num' => AuthWorkerModel::num(['status' => 'pending']),
            'auth_owner_num' => AuthOwnerModel::num(['status' => 'pending']),
            'auth_company_num' => AuthCompanyModel::num(['status' => 'pending']),
            'service_num' => ServiceModel::num(),
            'goods_num' => GoodsModel::num(),
            'job_num' => JobModel::num(),
            'wuye_service_num' => WuyeServiceModel::num()
        ];
        return $this->json(200, 'Success', $data);
    }
    /**
     * 清空缓存
     * @param
     * @return \think\response\Json
     */
    public function clear_cache()
    {
        Cache::clear();
        return $this->json(200, 'Success');
    }
}
