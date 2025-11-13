<?php

use App\Models\Agent;
use App\Models\SubAgent;
use App\Models\Employee;

function findUserbyUserId($user_id)
{
    $bookedBy = Agent::Where('user_id', $user_id)->first();

    if (!$bookedBy) {
        $bookedBy = SubAgent::Where('user_id', $user_id)->first();
    }

    if (!$bookedBy) {
        $bookedBy = Employee::Where('user_id', $user_id)->first();
    }

    return $bookedBy;
}
function findUserbyId($id)
{
    $bookedBy = Agent::Where('id', $id)->first();

    if (!$bookedBy) {
        $bookedBy = SubAgent::Where('id', $id)->first();
    }

    if (!$bookedBy) {
        $bookedBy = Employee::Where('id', $id)->first();
    }

    return $bookedBy;
}
