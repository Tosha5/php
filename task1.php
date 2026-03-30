<?php

function groupUsersByRole(array $users): array
{
    $result = [];
    
    foreach ($users as $user) {
        $name = $user['name'];
        $role = $user['role'];
        
        if (!isset($result[$role])) {
            $result[$role] = [];
        }
        
        $result[$role][] = $name;
    }
    
    return $result;
}

function groupUsersByRoleAlt(array $users): array
{
    return array_reduce($users, function(array $carry, array $user): array {
        $role = $user['role'];
        $name = $user['name'];
        
        $carry[$role][] = $name;
        return $carry;
    }, []);
}

$users = [
    ['name' => 'Ivan', 'role' => 'admin'],
    ['name' => 'Petr', 'role' => 'user'],
    ['name' => 'Anna', 'role' => 'admin'],
];

$groupedUsers = groupUsersByRole($users);

print_r($groupedUsers);
function groupUsersByRoleStrict(array $users): array
{
    $result = [];
    
    foreach ($users as $user) {
        if (!isset($user['name']) || !isset($user['role'])) {
            continue; 
        }
        
        $name = (string)$user['name'];
        $role = (string)$user['role'];
        
        if (!isset($result[$role])) {
            $result[$role] = [];
        }
        
        $result[$role][] = $name;
    }
    
    return $result;
}