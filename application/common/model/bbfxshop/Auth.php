<?php
// decompiled from Auth.php.decrypted.php
namespace app\common\model\bbfxshop;$Q8eBuEt32=array();$Q8eBuEt32[]=14;$Q8eBuEt32[]=15;$Q8eBuEt32[]=13;$Q8eBuEt32[]=19;$Q8eBuEt32[]=9;use think\Db;use think\Cache;
class Auth{
public static function getAuthList($AAAA_)
{
        global $_W;
        unset($Q8etIDQ);
        $Q8etIDQ=\app\common\model\bbfxshop\Plugin::getPayPlugin();
        $AAAA=$Q8etIDQ;
        unset($Q8etIDQ);
        $Q8etIDQ=\app\common\model\bbfxshop\Plugin::showAuth();
        $A____=$Q8etIDQ;
        $Q8ezAvPDQ=array();
        $Q8ezAvPDQ['id']=$AAAA_;
        unset($Q8etIDQ);
        $Q8etIDQ=Db::name("admin")->where($Q8ezAvPDQ)->find();
        $A___A=$Q8etIDQ;
        $Q8eDQ=$A___A['uniacid']>0;
        if (!($Q8eDQ)) {
            $Q8eDQ=(bool)empty($A___A);
            if (!$Q8eDQ) {
                $Q8eDQ=(bool)empty($A___A['role_id']);
            }
            if ($Q8eDQ) {
                // 超级管理员（uniacid=0 且 role_id=0）返回全部权限，避免首页数据总览被欢迎页替代
                if ($A___A['uniacid'] == 0) {
                    $Q8ezADQ = array();
                    $Q8eAllAuth = Db::name("bbfx_auth")->field('rule')->select();
                    foreach ($Q8eAllAuth as $Q8eAuth) {
                        if (!empty($Q8eAuth['rule'])) {
                            $Q8ezADQ[$Q8eAuth['rule']] = true;
                        }
                    }
                    return $Q8ezADQ;
                }
                $Q8ezADQ=array();
                return $Q8ezADQ;
            }
            $Q8ezAvPDQ=array();
            $Q8ezAvPDQ['id']=$A___A['role_id'];
            unset($Q8etIDQ);
            $Q8etIDQ=Db::name("bbfx_role")->where($Q8ezAvPDQ)->find();
            $A__A_=$Q8etIDQ;
            if (empty($A__A_)) {
                $Q8ezADQ=array();
                return $Q8ezADQ;
            }
            unset($Q8etIDQ);
            $Q8etIDQ=iunserializer($A__A_['auth_content']);
            $A__AA=$Q8etIDQ;
            $Q8ezAvPvPDQ=array();
            $Q8ezAvPvPDQ[]='in';
            $Q8ezAvPvPDQ[]=$A__AA;
            $Q8ezAvPDR=array();
            $Q8ezAvPDR['id']=$Q8ezAvPvPDQ;
            $Q8ezAvPDS=array();
            $Q8ezAvPDS[]='id';
            $Q8ezAvPDS[]='name';
            $Q8ezAvPDS[]='rule';
            $Q8ezAvPDS[]='pid';
            unset($Q8etIDQ);
            $Q8etIDQ=Db::name("bbfx_auth")->where($Q8ezAvPDR)->field($Q8ezAvPDS)->select();
            $A_A__=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=array_skey($A_A__,"id");
            $A_A__=$Q8etIDQ;
            if(empty($A_A__))goto Q8eeWjgxa;
            goto Q8exb;
            Q8eeWjgxa:
            $Q8ezADQ=array();
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8ezADQ;
            $A_A__=$Q8etIDQ;
        } else {
            $Q8ezADQ=array();
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8ezADQ;
            $A_A__=$Q8etIDQ;
        }
        Q8exb:
        $Q8ezADQ=array();
        unset($Q8etIDQ);
        $Q8etIDQ=$Q8ezADQ;
        $A_A_A=$Q8etIDQ;
        unset($Q8eEc1);
        $Q8eEc1=array();
        foreach($A_A__ as $A_AA_=>$A_AAA){$Q8eEc1[$A_AA_]=$A_AAA;};
        $Q8e1i=0;
        Q8ex12:
        $A____A="count";
        $Q8eeFDQ=$A____A($Q8eEc1);
        $Q8eDQ=$Q8e1i<$Q8eeFDQ;
        if ($Q8eDQ) {
            unset($Q8etIDQ);
            $Q8etIDQ="array_keys";
            $A___A_=$Q8etIDQ;
            $Q8eeFDQ=$A___A_($Q8eEc1);
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eeFDQ;
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$A_AA_[$Q8e1i];
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eEc1[$A_AA_];
            $A_AAA=$Q8etIDQ;
            $Q8eDQ=!empty($A_AAA['pid']);
            if ($Q8eDQ) {
                unset($Q8etIDQ);
                $Q8etIDQ=self::getParentAuth($A_AAA['pid']);
                $AA___=$Q8etIDQ;
                $Q8eDQ=!empty($AA___);
                if($Q8eDQ)goto Q8eeWjgxp;
                goto Q8ex13;
                Q8eeWjgxp:
                unset($Q8eEc2);
                $Q8eEc2=array();
                foreach($AA___ as $AA__A=>$AA_A_){$Q8eEc2[$AA__A]=$AA_A_;};
                $Q8e2i=0;
                Q8exq:
                unset($Q8etIDQ);
                $Q8etIDQ="count";
                $AAAAA=$Q8etIDQ;
                $Q8eeFDQ=$AAAAA($Q8eEc2);
                $Q8eDQ=$Q8e2i<$Q8eeFDQ;
                if($Q8eDQ)goto Q8eeWjgxu;
                goto Q8ex13;
                Q8eeWjgxu:
                unset($Q8etIDQ);
                $Q8etIDQ="array_keys";
                $A_____=$Q8etIDQ;
                $Q8eeFDQ=$A_____($Q8eEc2);
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eeFDQ;
                $AA__A=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$AA__A[$Q8e2i];
                $AA__A=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eEc2[$AA__A];
                $AA_A_=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=true;
                $A_A_A[$AA_A_['id']]=$Q8etIDQ;
                $Q8e2i=$Q8e2i+1;
                goto Q8exq;
            }
            Q8ex13:
            $Q8e1i=$Q8e1i+1;
            goto Q8ex12;
        }
        $Q8ezADQ=array();
        unset($Q8etIDQ);
        $Q8etIDQ=$Q8ezADQ;
        $AA_AA=$Q8etIDQ;
        $Q8ezAvPDQ=array();
        $Q8ezAvPDQ['type']=0;
        $Q8ezAvPDR=array();
        $Q8ezAvPDR[]='id';
        $Q8ezAvPDR[]='name';
        $Q8ezAvPDR[]='rule';
        unset($Q8etIDQ);
        $Q8etIDQ=Db::name("bbfx_auth")->where($Q8ezAvPDQ)->field($Q8ezAvPDR)->select();
        $AAA__=$Q8etIDQ;
        unset($Q8eEc1);
        $Q8eEc1=array();
        foreach($AAA__ as $A_AA_=>$A_AAA){$Q8eEc1[$A_AA_]=$A_AAA;};
        $Q8e1i=0;
        Q8ex3h:
        $A_A___="count";
        $Q8eeFDQ=$A_A___($Q8eEc1);
        $Q8eDQ=$Q8e1i<$Q8eeFDQ;
        if ($Q8eDQ) {
            unset($Q8etIDQ);
            $Q8etIDQ="array_keys";
            $A_A__A=$Q8etIDQ;
            $Q8eeFDQ=$A_A__A($Q8eEc1);
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eeFDQ;
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$A_AA_[$Q8e1i];
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eEc1[$A_AA_];
            $A_AAA=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=false;
            $AAA_A=$Q8etIDQ;
            $Q8eDQ=!empty($AAAA);
            if ($Q8eDQ) {
                unset($Q8eEc2);
                $Q8eEc2=array();
                foreach($AAAA as $AA__A=>$AA_A_){$Q8eEc2[$AA__A]=$AA_A_;};
                $Q8e2i=0;
                Q8ex22:
                unset($Q8etIDQ);
                $Q8etIDQ="count";
                $A__A__=$Q8etIDQ;
                $Q8eeFDQ=$A__A__($Q8eEc2);
                $Q8eDQ=$Q8e2i<$Q8eeFDQ;
                if($Q8eDQ)goto Q8eeWjgx28;
                goto Q8ex2b;
                Q8eeWjgx28:
                unset($Q8etIDQ);
                $Q8etIDQ="array_keys";
                $A__A_A=$Q8etIDQ;
                $Q8eeFDQ=$A__A_A($Q8eEc2);
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eeFDQ;
                $AA__A=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$AA__A[$Q8e2i];
                $AA__A=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eEc2[$AA__A];
                $AA_A_=$Q8etIDQ;
                $Q8evPDQ="/" . $AA_A_;
                $Q8evPDR=$Q8evPDQ . "/";
                unset($Q8etIDQ);
                $Q8etIDQ="strstr";
                $A___AA=$Q8etIDQ;
                $Q8eeFDQ=$A___AA($A_AAA['rule'],$Q8evPDR);
                if ($Q8eeFDQ) {
                    unset($Q8etIDQ);
                    $Q8etIDQ=true;
                    $AAA_A=$Q8etIDQ;
                    goto Q8ex2b;
                }
                $Q8e2i=$Q8e2i+1;
                goto Q8ex22;
            }
            Q8ex2b:
            $Q8eDQ=!$AAA_A;
            $Q8eDS=(bool)$Q8eDQ;
            if ($Q8eDS) {
                $Q8eDR=$A_AAA['pid']!=25;
                $Q8eDS=(bool)$Q8eDR;
            }
            if ($Q8eDS) {
                unset($Q8etIDQ);
                $Q8etIDQ=true;
                $AAA_A=$Q8etIDQ;
            }
            $Q8eDQ=!$AAA_A;
            $Q8eDV=(bool)$Q8eDQ;
            $Q8eDY=!$Q8eDV;
            if ($Q8eDY) {
                $Q8eDR=$A___A['uniacid']>0;
                $Q8eDU=(bool)$Q8eDR;
                if ($Q8eDU) {
                    unset($Q8etIDX);
                    $Q8etIDX="strstr";
                    unset($Q8etIDZ);
                    $Q8etIDZ=$Q8etIDX;
                    unset($Q8etIDQ);
                    $Q8etIDQ=$Q8etIDZ;
                    $A__AA_=$Q8etIDQ;
                    $Q8eeFDQ=$A__AA_($A_AAA['rule'],"auth/");
                    $Q8eDT=(bool)$Q8eeFDQ;
                    $Q8eDW=!$Q8eDT;
                    if ($Q8eDW) {
                        $Q8eDS=$A_AAA['rule']=='/auth';
                        $Q8eDT=(bool)$Q8eDS;
                    }
                    $Q8eDU=(bool)$Q8eDT;
                }
                $Q8eDV=(bool)$Q8eDU;
            }
            if ($Q8eDV) {
                unset($Q8etIDQ);
                $Q8etIDQ=false;
                $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
                goto Q8ex3i;
            }
            $Q8eDQ=$A____!=1;
            $Q8eDR=(bool)$Q8eDQ;
            if ($Q8eDR) {
                $Q8ezAvPDQ=array();
                $Q8ezAvPDQ[]='/site/thanks';
                $Q8ezAvPDQ[]='/site/index';
                $Q8ezAvPDQ[]='/site/update';
                unset($Q8etIDS);
                $Q8etIDS="in_array";
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8etIDS;
                $A__AAA=$Q8etIDQ;
                $Q8eeFDR=$A__AAA($A_AAA['rule'],$Q8ezAvPDQ);
                $Q8eDR=(bool)$Q8eeFDR;
            }
            if ($Q8eDR) {
                unset($Q8etIDQ);
                $Q8etIDQ=false;
                $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
                goto Q8ex3i;
            }
            $Q8eDQ=!empty($A_A__[$A_AAA['id']]);
            $Q8eDS=(bool)$Q8eDQ;
            $Q8eDT=!$Q8eDS;
            if ($Q8eDT) {
                $Q8eDR=$A___A['uniacid']==0;
                $Q8eDS=(bool)$Q8eDR;
            }
            if (!($Q8eDS)) {
                unset($Q8etIDQ);
                $Q8etIDQ=true;
                $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
            } else {
                $Q8eDQ=!empty($A_A_A[$A_AAA['id']]);
                if ($Q8eDQ) {
                    unset($Q8etIDQ);
                    $Q8etIDQ=true;
                    $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
                    goto Q8ex3i;
                }
                unset($Q8etIDQ);
                $Q8etIDQ=false;
                $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
            }
            Q8ex3i:
            $Q8e1i=$Q8e1i+1;
            goto Q8ex3h;
        }
        $Q8ezAvPvPvPDQ=array();
        $Q8ezAvPvPvPDQ[]=1;
        $Q8ezAvPvPvPDQ[]=2;
        $Q8ezAvPvPDR=array();
        $Q8ezAvPvPDR[]='in';
        $Q8ezAvPvPDR[]=$Q8ezAvPvPvPDQ;
        $Q8ezAvPDS=array();
        $Q8ezAvPDS['type']=$Q8ezAvPvPDR;
        $Q8ezAvPDT=array();
        $Q8ezAvPDT[]='id';
        $Q8ezAvPDT[]='name';
        $Q8ezAvPDT[]='rule';
        unset($Q8etIDQ);
        $Q8etIDQ=Db::name("bbfx_auth")->where($Q8ezAvPDS)->field($Q8ezAvPDT)->select();
        $AAA__=$Q8etIDQ;
        unset($Q8eEc1);
        $Q8eEc1=array();
        foreach($AAA__ as $A_AA_=>$A_AAA){$Q8eEc1[$A_AA_]=$A_AAA;};
        $Q8e1i=0;
        Q8ex7a:
        $A_A_A_="count";
        $Q8eeFDQ=$A_A_A_($Q8eEc1);
        $Q8eDQ=$Q8e1i<$Q8eeFDQ;
        if ($Q8eDQ) {
            unset($Q8etIDQ);
            $Q8etIDQ="array_keys";
            $A_A_AA=$Q8etIDQ;
            $Q8eeFDQ=$A_A_AA($Q8eEc1);
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eeFDQ;
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$A_AA_[$Q8e1i];
            $A_AA_=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eEc1[$A_AA_];
            $A_AAA=$Q8etIDQ;
            $Q8eDQ=!empty($A_A__[$A_AAA['id']]);
            $Q8eDS=(bool)$Q8eDQ;
            $Q8eDT=!$Q8eDS;
            if ($Q8eDT) {
                $Q8eDR=$A___A['uniacid']==0;
                $Q8eDS=(bool)$Q8eDR;
            }
            if ($Q8eDS) {
                unset($Q8etIDQ);
                $Q8etIDQ=true;
                $AA_AA[$A_AAA['rule']]=$Q8etIDQ;
            }
            $Q8e1i=$Q8e1i+1;
            goto Q8ex7a;
        }
        return $AA_AA;
}protected static function getParentAuth($A_AA_A,$A_AAA_=[])
{
        $Q8ezAvPDQ=array();
        $Q8ezAvPDQ['id']=$A_AA_A;
        unset($Q8etIDQ);
        $Q8etIDQ=Db::name("bbfx_auth")->where($Q8ezAvPDQ)->find();
        $A_AA__=$Q8etIDQ;
        if (empty($A_AA__)) {
            return $A_AAA_;
        }
        unset($Q8etIDQ);
        $Q8etIDQ=$A_AA__;
        $A_AAA_[]=$Q8etIDQ;
        if ($A_AA__['pid']==0) {
            return $A_AAA_;
        }
        return self::getParentAuth($A_AA__['pid'],$A_AAA_);
}public static function getAllAuthList()
{
        global $_W;
        unset($Q8etIDQ);
        $Q8etIDQ=\app\common\model\bbfxshop\Plugin::getPayPlugin();
        $A_AAAA=$Q8etIDQ;
        unset($Q8etIDQ);
        $Q8etIDQ=\app\common\model\bbfxshop\Plugin::showAuth();
        $AA____=$Q8etIDQ;
        unset($Q8etIDQ);
        $Q8etIDQ=Db::name("bbfx_auth")->order('sort desc')->select();
        $AA___A=$Q8etIDQ;
        $Q8ezADQ=array();
        unset($Q8etIDQ);
        $Q8etIDQ=$Q8ezADQ;
        $AA__A_=$Q8etIDQ;
        unset($Q8eEc1);
        $Q8eEc1=array();
        foreach($AA___A as $AA__AA=>$AA_A__){$Q8eEc1[$AA__AA]=$AA_A__;};
        $Q8e1i=0;
        Q8exa7:
        $AAAAA_="count";
        $Q8eeFDQ=$AAAAA_($Q8eEc1);
        $Q8eDQ=$Q8e1i<$Q8eeFDQ;
        if ($Q8eDQ) {
            unset($Q8etIDQ);
            $Q8etIDQ="array_keys";
            $AAAAAA=$Q8etIDQ;
            $Q8eeFDQ=$AAAAAA($Q8eEc1);
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eeFDQ;
            $AA__AA=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$AA__AA[$Q8e1i];
            $AA__AA=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=$Q8eEc1[$AA__AA];
            $AA_A__=$Q8etIDQ;
            unset($Q8etIDQ);
            $Q8etIDQ=false;
            $AA_A_A=$Q8etIDQ;
            unset($Q8eEc2);
            $Q8eEc2=array();
            foreach($A_AAAA as $AA_AA_=>$AA_AAA){$Q8eEc2[$AA_AA_]=$AA_AAA;};
            $Q8e2i=0;
            Q8ex8i:
            unset($Q8etIDQ);
            $Q8etIDQ="count";
            $AAA_A_=$Q8etIDQ;
            $Q8eeFDQ=$AAA_A_($Q8eEc2);
            $Q8eDQ=$Q8e2i<$Q8eeFDQ;
            if ($Q8eDQ) {
                unset($Q8etIDQ);
                $Q8etIDQ="array_keys";
                $AAA_AA=$Q8etIDQ;
                $Q8eeFDQ=$AAA_AA($Q8eEc2);
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eeFDQ;
                $AA_AA_=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$AA_AA_[$Q8e2i];
                $AA_AA_=$Q8etIDQ;
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8eEc2[$AA_AA_];
                $AA_AAA=$Q8etIDQ;
                $Q8eDQ=$AA_A__['type']==0;
                $Q8eDT=(bool)$Q8eDQ;
                if ($Q8eDT) {
                    $Q8evPDR="/" . $AA_AAA;
                    $Q8evPDS=$Q8evPDR . "/";
                    unset($Q8etIE1);
                    $Q8etIE1="strstr";
                    unset($Q8etIDQ);
                    $Q8etIDQ=$Q8etIE1;
                    $AAA___=$Q8etIDQ;
                    $Q8eeFDQ=$AAA___($AA_A__['rule'],$Q8evPDS);
                    $Q8eDT=(bool)$Q8eeFDQ;
                }
                $Q8eDX=(bool)$Q8eDT;
                $Q8eDZ=!$Q8eDX;
                if ($Q8eDZ) {
                    $Q8eDU=$AA_A__['type']==1;
                    $Q8eDW=(bool)$Q8eDU;
                    if ($Q8eDW) {
                        $Q8evPDV=$AA_AAA . "/";
                        unset($Q8etIDY);
                        $Q8etIDY="strstr";
                        unset($Q8etIE0);
                        $Q8etIE0=$Q8etIDY;
                        unset($Q8etIDQ);
                        $Q8etIDQ=$Q8etIE0;
                        $AAA__A=$Q8etIDQ;
                        $Q8eeFDR=$AAA__A($AA_A__['rule'],$Q8evPDV);
                        $Q8eDW=(bool)$Q8eeFDR;
                    }
                    $Q8eDX=(bool)$Q8eDW;
                }
                if ($Q8eDX) {
                    unset($Q8etIDQ);
                    $Q8etIDQ=true;
                    $AA_A_A=$Q8etIDQ;
                    goto Q8ex8k;
                }
                $Q8e2i=$Q8e2i+1;
                goto Q8ex8i;
            }
            Q8ex8k:
            $Q8eDQ=!$AA_A_A;
            $Q8eDS=(bool)$Q8eDQ;
            if ($Q8eDS) {
                $Q8eDR=$AA_A__['pid']!=25;
                $Q8eDS=(bool)$Q8eDR;
            }
            $Q8eDW=(bool)$Q8eDS;
            if ($Q8eDW) {
                unset($Q8etIDX);
                $Q8etIDX="strstr";
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8etIDX;
                $AAAA__=$Q8etIDQ;
                $Q8eeFDQ=$AAAA__($AA_A__['rule'],"auth/");
                $Q8eDT=!$Q8eeFDQ;
                $Q8eDV=(bool)$Q8eDT;
                if ($Q8eDV) {
                    $Q8eDU=$AA_A__['rule']!='/auth';
                    $Q8eDV=(bool)$Q8eDU;
                }
                $Q8eDW=(bool)$Q8eDV;
            }
            if ($Q8eDW) {
                unset($Q8etIDQ);
                $Q8etIDQ=true;
                $AA_A_A=$Q8etIDQ;
            }
            $Q8eDR=(bool)$AA_A_A;
            if ($Q8eDR) {
                $Q8eDQ=$AA____!=1;
                $Q8eDR=(bool)$Q8eDQ;
            }
            $Q8eDS=(bool)$Q8eDR;
            if ($Q8eDS) {
                $Q8ezAvPDQ=array();
                $Q8ezAvPDQ[]='/site/thanks';
                $Q8ezAvPDQ[]='/site/index';
                $Q8ezAvPDQ[]='/site/update';
                unset($Q8etIDT);
                $Q8etIDT="in_array";
                unset($Q8etIDQ);
                $Q8etIDQ=$Q8etIDT;
                $AAAA_A=$Q8etIDQ;
                $Q8eeFDR=$AAAA_A($AA_A__['rule'],$Q8ezAvPDQ);
                $Q8eDS=(bool)$Q8eeFDR;
            }
            if ($Q8eDS) {
                unset($Q8etIDQ);
                $Q8etIDQ=false;
                $AA_A_A=$Q8etIDQ;
            }
            if ($AA_A_A) {
                unset($Q8etIDQ);
                $Q8etIDQ=$AA_A__;
                $AA__A_[]=$Q8etIDQ;
            }
            $Q8e1i=$Q8e1i+1;
            goto Q8exa7;
        }
        return $AA__A_;
}
}
