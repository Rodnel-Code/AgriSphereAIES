<?php
declare(strict_types=1);
ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
require __DIR__.'/../config/database.php';
require __DIR__.'/../app/core.php';
require __DIR__.'/../app/auth.php';
require __DIR__.'/../app/mail.php';
require __DIR__.'/../app/resources.php';
require __DIR__.'/../app/operations.php';
require __DIR__.'/../app/service.php';
try {
    $method=$_SERVER['REQUEST_METHOD'];
    check(in_array($method,['GET','POST','PATCH','DELETE'],true),'Method not allowed',405);
    $resource=$_GET['r']??'';
    check(is_string($resource)&&preg_match('/^[a-z_]{1,45}$/D',$resource),'Invalid route',404);
    if($resource==='forgot'){
        $resetTrace=bin2hex(random_bytes(6));
        header('X-Reset-Request: '.$resetTrace);
        mailLog('request received');
    }
    $id=filter_var($_GET['id']??0,FILTER_VALIDATE_INT);
    check($id!==false && $id>=0,'Invalid id');
    $input=[];
    if($method!=='GET'){
        // Custom header forces cross-origin browser writes through an ungranted CORS preflight.
        check(($_SERVER['HTTP_X_AIES']??'')==='1' && ($_SERVER['HTTP_SEC_FETCH_SITE']??'same-origin')==='same-origin','Invalid request origin',403);
        check(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0])==='application/json','JSON required',415);
        $raw=file_get_contents('php://input',false,null,0,65537);
        check(strlen($raw)<=65536,'Body too large',413);
        $input=json_decode($raw?:'{}',true,16);
        check(is_array($input),'Invalid JSON',400);
    }
    if(isset($resetTrace)) mailLog('connecting to database');
    $db=connect();
    $permissions=[];
    $db->beginTransaction();
    if(isset($resetTrace)) mailLog('checking request and account');
    $result=dispatchRequest();
    $db->commit();
    $encoded=json_encode(['data'=>deliverPending($result)],JSON_THROW_ON_ERROR);
    if(isset($cookieToken)) setcookie('aies_session',$cookieToken,[
        'expires'=>$cookieToken===''?1:0,'path'=>str_replace(' ', '%20', dirname($_SERVER['SCRIPT_NAME'])) ?: '/',
        'secure'=>!empty($_SERVER['HTTPS']) || getenv('AIES_SECURE')!=='0','httponly'=>true,'samesite'=>'Strict']);
    echo $encoded;
} catch(Throwable $e) {
    if(isset($db)&&$db->inTransaction()) $db->rollBack();
    $status=$e instanceof ApiError?$e->getCode():500;
    if ($e instanceof PDOException) {
        $code = (int)($e->errorInfo[1] ?? 0);
        error_log("MySQL request failure $code");
        $status = in_array($code, [1048,1062,1205,1213,1264,1292,1364,1406,1451,1452,3819,4025], true) ? 409 : 503;
    }
    if(isset($resetTrace)){
        $mysql=(int)($e->errorInfo[1] ?? 0);
        mailLog("request failed http=$status mysql=$mysql at ".basename($e->getFile()).':'.$e->getLine());
    }
    if($status===500) error_log(get_class($e).' '.$e->getCode().' in '.basename($e->getFile()).':'.$e->getLine());
    http_response_code($status);
    echo json_encode(['error'=>$e instanceof ApiError?$e->getMessage():($status===409?'Conflicting or invalid record':'Server error')]);
}
function dispatchRequest(): mixed {
    global $method,$resource,$id;
    if($method==='GET' && $resource==='options') return [
        'roles'=>many('roles',['privileged'=>0],['projection'=>['id'=>1,'name'=>1]]),
        'branches'=>many('branches',['active'=>1],['projection'=>['id'=>1,'name'=>1,'code'=>1]])];
    if($method==='POST' && in_array($resource,['register','login','forgot','verify','recover','help'],true)) return publicAuth($resource);
    authenticate();
    if($method==='GET' && $resource==='session'){
        global $session;
        return ['scope'=>$session['scope'],'me'=>$session['scope']==='full'?readResource('me',0):null];
    }
    if($method==='GET' && $resource==='bundle'){
        $keys=explode(',',(string)($_GET['keys']??''));
        check(count($keys)<=16);
        $data=[];
        foreach(array_unique($keys) as $key){
            check(preg_match('/^[a-z_]+$/D',$key)&&$key!=='suggest');
            $data[$key]=readResource($key,0);
        }
        return $data;
    }
    if($method==='GET') return readResource($resource,$id);
    if($method==='POST' && in_array($resource,['logout','password','codes','ack','approve','reject','unlock','deactivate','role','temporary','create_user','resend_account'],true)) return accountAction($resource,$id);
    $result=writeResource($resource,$id,$method);
    audit($method.'_'.$resource,$result['id']??($id?:null));
    return $result;
}
