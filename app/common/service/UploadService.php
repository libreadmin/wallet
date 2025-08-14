<?php
/**
 * 上传
 */
namespace app\common\service;

use think\facade\Filesystem;
use think\facade\Config;

class UploadService extends BaseService
{
    /**
     * 上传公共文件
     * @param \think\File $file 文件
     * @return string
     */
    public static function uploadFile($file)
    {
        return Filesystem::disk('public')->putFile('', $file);
    }
    /**
     * 上传本地文件
     * @param \think\File $file 文件
     * @return string
     */
    public static function uploadLocalFile($file)
    {
        return Filesystem::putFile('', $file);
    }
    /**
     * 提取文件扩展名
     * @param string $filepath 文件路径
     * @return string
     */
    public static function getFileExt($filepath = '')
    {
        return pathinfo($filepath, PATHINFO_EXTENSION);
    }
    /**
     * 文件名补全为url访问地址
     * @param string $filename 文件名称
     * @return string
     */
    public static function getUrl($filename = '')
    {
        if (env('app.static_host') && env('app.static_host') != env('app.host')) {
            return env('app.static_host') . '/' . str_replace('\\', '/', $filename);
        } else {
            return env('app.static_host') . Config::get('filesystem.disks.public.url') . '/' . str_replace('\\', '/', $filename);
        }
    }
    /**
     * URL变路径
     * @param string $url 文件访问地址
     * @return string
     */
    public static function urlToPath($url = '')
    {
        $url_item = explode('/', $url);
        $path = substr($url, strlen($url_item[0] . '/' . $url_item[1] . '/' . $url_item[2] . '/'));
        return app()->getRootPath() . 'public/' .$path;
    }
    /**
     * 文件名变路径
     * @param string $name 文件名
     * @return string
     */
    public static function nameToPath($name = '')
    {
        if (substr($name, 0, 1) != '/' && substr($name, 0, 1) != '\\') {
            $name = '/'.$name;
        }
        return Config::get('filesystem.disks.public.root') . $name;
    }
}
