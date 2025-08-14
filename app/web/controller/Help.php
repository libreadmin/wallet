<?php
/**
 * 帮助
 */
namespace app\web\controller;

use app\web\model\HelpModel;

class Help extends BaseController
{
    /**
     * 获取全部标题
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function getAll($language = '')
    {
        if ($language != 'cn' && $language != 'en' && $language != 'kor' && $language != 'jp' && $language != 'cht') {
            return $this->json(400, 'Parameter error');
        }
        $help_all_title = HelpModel::getAllTitle($language);
        $help_common_title = HelpModel::getAllCommonTitle($language);
        return $this->json(200, 'Success', [
            'title' => $help_all_title,
            'common' => $help_common_title
        ]);
    }
    /**
     * 获取详情
     * @param int $id 帮助ID
     * @param string $language 语言，cn中文，en英文，kor韩文，jp日文，cht繁体中文
     * @return \think\response\Json
     */
    public function detail($id = '', $language = '')
    {
        if (empty($id)) {
            $help_info = HelpModel::getFirstDetail($language);
        } else {
            $help_info = HelpModel::getDetail($id);
        }
        if (!$help_info) {
            return $this->json(400, 'No data');
        }
        $jump_info = HelpModel::getNextAndPrev($help_info['is_common'], $help_info['id'], $help_info['language']);
        unset($help_info['language']);
        return $this->json(200, 'Success', [
            'prev' => $jump_info['prev'],
            'next' => $jump_info['next'],
            'help' => $help_info
        ]);
    }
}
