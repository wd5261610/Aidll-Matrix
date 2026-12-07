<?php
// decompiled from Repurchase.php.decrypted.php
namespace app\common\model\bbfxshop;
use think\Model;
use think\Db;
use app\common\model\bbfxshop\User;

class Repurchase extends Model{
public static function getSet()
{
        $v1=defined("A___AA_A_A__AA");
        if (!$v1) {
            $v1=define("A___AA_A_A__AA", "A___AA_A_A_A__");
        }
        
        unset($config);
        $config=$v1;
        global $_W;
        unset($config);
        $config=$_W['base'];
        $config2=$config;
        if (empty($config2)) {
            unset($config);
            $config=\app\common\model\bbfxshop\Common::getConfig(true);
            $config2=$config;
        }
        return $config2['fenxiao'];
}
}
