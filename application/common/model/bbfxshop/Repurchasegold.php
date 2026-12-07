<?php
// decompiled from Repurchasegold.php
namespace app\common\model\bbfxshop;
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;

class Repurchasegold extends Model
{
    public static function getSet()
    {
        global $_W;
        $config = $_W['base'];
        if (empty($config)) {
            $config = \app\common\model\bbfxshop\Common::getConfig(true);
        }
        return $config['fenxiao'];
    }
}
