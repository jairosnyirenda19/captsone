<?php

namespace App\Traits;

use App\Models\User;

trait HasAuthorization
{
    protected function isAuthorized(User $user, string $model, string $mode)
    {
        $roleOnUser = $user->roleOnUser;
        $role = ($roleOnUser) ? $roleOnUser->role : null;

        # It is important for every user to have a role, if not it will not authorize the request
        if($role == null)
            return false;

        # In cases where the user is the system administrator with role level of 5, is a super user
        if($role->level == 5)
            return true;
   
        $permissionModel = \App\Models\PermissionModel::where('name', $model)->get()->first();
        # NOTE: if this permission model does not exist, it will proceed and authorize the request   
        if($permissionModel == null)
            return true;
            
        $permission = \App\Models\Permission::where('permission_model_id', $permissionModel->id)
            ->where('mode', $mode)
            ->get()
            ->first();

        # NOTE: if this permission does not exist, it will proceed and authorize the request    
        if($permission == null)
            return true;          

        # Checking permission on user's assigned role    
        $permissionsOnRole = \App\Models\PermissionsOnRole::where('permission_id', $permission->id)
            ->where('role_id', $role->id)
            ->get()
            ->first();

        if($permissionsOnRole != null)
            return true;

        # Checking permission on user assigned      
        $permissionOnUsers = \App\Models\PermissionsOnUser::where('permission_id', $permission->id)
            ->where('user_id', $user->id)
            ->get()
            ->first();
        
        if($permissionOnUsers != null)
            return true;

        # Checking permissions from permission groups both for role
        $permissionGroupsOnRole = \App\Models\PermissionGroupsOnRole::where('role_id', $role->id)->get();
        foreach ($permissionGroupsOnRole as $permissionGroupOnRole) {
            $permissionGroup = $permissionGroupOnRole->permissionGroup;
            $permissionsOnPermissionGroup = \App\Models\PermissionsOnPermissionGroup::where('permission_group_id', $permissionGroup->id)
                ->where('permission_id', $permission->id)
                ->get()
                ->first();

            if($permissionsOnPermissionGroup != null)
                return true;
        }

        # Checking permissions from permission groups both for user
        $permissionGroupsOnUser = \App\Models\PermissionGroupsOnUser::where('user_id', $user->id)->get();
        foreach ($permissionGroupsOnUser as $permissionGroupOnUser) {
            $permissionGroup = $permissionGroupOnUser->permissionGroup;
            $permissionsOnPermissionGroup = \App\Models\PermissionsOnPermissionGroup::where('permission_group_id', $permissionGroup->id)
                ->where('permission_id', $permission->id)
                ->get()
                ->first();

            if($permissionsOnPermissionGroup != null)
                return true;
        }
        # If all the permission checks have failed, there no other way but deny authorization
        return false;
    }
}