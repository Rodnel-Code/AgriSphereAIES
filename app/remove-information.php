<?php
declare(strict_types=1);

// The caller authenticates the session and owns the transaction.
function removeInformation(string $action, int $id): array {
    global $db,$session;
    permit('admin');
    $kind=val('kind','short');
    check($id>0 && in_array($kind,['request','user'],true));
    $request=$kind==='request';
    $sql=$request ? 'SELECT * FROM registrations WHERE id=? FOR UPDATE'
                  : 'SELECT * FROM users WHERE id=? FOR UPDATE';
    $stmt=$db->prepare($sql);
    $stmt->execute([$id]);
    $row=$stmt->fetch();
    check($row,'Record no longer available.',404);
    if($request){
        check($row['state']==='rejected' && $row['user_id']===null,'Only a rejected request can be removed.',409);
    } else {
        check($id!==uid() && in_array($row['state'],['deactivated','rejected'],true),
            'Only deactivated or rejected accounts can be removed.',409);
    }

    // Bind the five-second wait to this admin session, target and current record.
    $prepare=$action==='prepare_removal';
    $now=(int)floor(microtime(true)*1000);
    $issued=$prepare ? (string)$now : val('issued','short');
    $proof=secretDigest('remove:'.$session['id'].':'.$kind.':'.$issued.':'.hash('sha256',serialize($row)));
    if($prepare) return ['issued'=>$issued,'proof'=>$proof];
    check($action==='remove_information' && hash_equals($proof,val('proof')),'Reopen the confirmation dialog.',409);
    check($now-(int)$issued>=5000 && $now-(int)$issued<=300000,'Wait five seconds or reopen the confirmation dialog.',409);

    $run=static function(string $sql,int $key) use ($db): void {
        $db->prepare($sql)->execute([$key]);
    };
    if($request){
        // Unverified numbers are not evidence of ownership of an employee record.
        $run("DELETE FROM notifications WHERE screen='registration-10' AND record_key=CAST(? AS BINARY)",$id);
        $run('DELETE FROM registrations WHERE id=?',$id);
        audit('REMOVE_REJECTED_REQUEST',$id);
        return ['removed'=>true];
    }

    $employee=(int)$row['employee_id'];
    $tech=one('technicians',['employee_id'=>$employee]);
    if($tech){
        $tid=(int)$tech['id'];
        check(!one('visits',['technician_id'=>$tid,'state'=>['IN'=>['assigned','started']]]),
            'Reassign or complete active technician visits before removal.',409);
        $run('DELETE FROM technician_shifts WHERE technician_id=?',$tid);
        $run('DELETE FROM technician_skills WHERE technician_id=?',$tid);
        $run('DELETE FROM attendance WHERE technician_id=?',$tid);
        $run('DELETE FROM leave_periods WHERE technician_id=?',$tid);
        $run('UPDATE tickets SET assigned_technician_id=NULL WHERE assigned_technician_id=?',$tid);
        $run('DELETE FROM technicians WHERE id=?',$tid);
    }
    $run("DELETE FROM notifications WHERE screen IN ('lock-10','password-10') AND record_key=CAST(? AS BINARY)",$id);
    $run("DELETE n FROM notifications n JOIN registrations r ON n.record_key=CAST(r.id AS BINARY)
          WHERE n.screen='registration-10' AND r.user_id=?",$id);
    $run("DELETE n FROM notifications n JOIN reset_requests r ON n.record_key=CAST(r.id AS BINARY)
          WHERE n.screen='reset-10' AND r.user_id=?",$id);
    $run('DELETE FROM notifications WHERE user_id=?',$id);
    $run('DELETE FROM credentials WHERE user_id=?',$id);
    $run('DELETE FROM user_sessions WHERE user_id=?',$id);
    $run('DELETE FROM branch_grants WHERE user_id=?',$id);
    $run('DELETE FROM reset_requests WHERE user_id=?',$id);
    $run('DELETE FROM registrations WHERE user_id=?',$id);
    $run('DELETE FROM users WHERE id=?',$id);
    $run('DELETE FROM employees WHERE id=?',$employee);
    audit('REMOVE_USER_INFORMATION',$id);
    return ['removed'=>true];
}
