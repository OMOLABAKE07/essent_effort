<?php

namespace App\Http\Controllers\Core;

use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Mail\RoleMail;
use App\Models\Position;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AclController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Core/ACL/Index');
    }
    private function sendRoleMail($data)
    {
        $reciever = config('moest.edutams_notification_email');
        Mail::to($reciever)->send(new RoleMail($data));
    }
    public function roles(Request $request)
    {
        $roles = Role::all();
        return response()->json(['status' => true, 'data' => $roles]);
    }

    public function create_role(Request $request)
    {
        $user = Auth::user();
        $role = Role::create([
            'name' => $request->input('name'),
            'description' => $request->input('description')
        ]);

        activity()
            ->performedOn($role)
            ->withProperties([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'created_by' => Auth::user()->lname . ' ' . Auth::user()->fname
            ])
            ->log('New role created');

    
        $user_info =  "{$user->lname} {$user->fname}  ({$user->email}, {$user->userid}, UserType: {$user->user_type->user_type_name})";
        $msg = [
            'subject' => 'New Role Created',
            'body' => 'A new role (' . $request->input('name') . ')' . ' has been created by ' . $user_info. ' on ' . Carbon::now(),
            'type' => 'create_role'
        ];

        $this->sendRoleMail($msg);
        return response()->json(['status' => true, 'data' => $role]);
    }

    public function update_role(Request $request, $id)
    {
        $user =  Auth::user();
        $user_info =  "{$user->lname} {$user->fname}  ({$user->email}, {$user->userid}, UserType: {$user->user_type->user_type_name})";
        $role = Role::where('id', $id)->first();
        $prev_role = Role::where('id', $id)->first();;

        $role->name = $request->input('name');
        $role->description = $request->input('description');
        $role->save();

        activity()
            ->performedOn($role)
            ->withProperties([
                'prev_name' => $prev_role->name,
                'updated_name' =>  $request->input('name'),
                'prev_description' => $prev_role->description,
                'description' => $request->input('description'),
                'created_by' => Auth::user()->lname . ' ' . Auth::user()->fname
            ])
            ->log('Role updated');

        $msg = [
            'subject' => 'Role Updated',
            'body' => 'User role was updated by ' . $user_info . '  details can be found below:',
            'detail' => [
                'previous_role_name' => $prev_role->name,
                'previous_description' => $prev_role->description,
                'new_role_name' => $request->input('name'),
                'new_description' => $request->input('description'),
            ],
            'type' => 'update_role'
        ];

        $this->sendRoleMail($msg);

        return response()->json(['status' => true, 'data' => $role]);
    }



    public function get_all_permission(Request $request)
    {
        $permission = Permission::all();
        return response()->json(['status' => true, 'data' => $permission]);
    }


    /**
     * This function get all permission with or without role permission
     */
    public function permission_with_perm_has_role(Request $request, $role_id)
    {
        $permission = Permission::leftJoin('role_has_permissions  AS r', function ($join) use ($role_id) {
            $join->on('permissions.id', '=', 'r.permission_id')
                ->on('r.role_id', '=', DB::raw($role_id));
        })->selectRaw('permissions.* , IF (r.permission_id > 0, 1, 0) AS status')->orderBy('permissions.id', 'asc')->get();
        return response()->json(['status' => true, 'data' => $permission]);
    }


    /**
     * This function get all permission with or without role permission
     */
    public function permission_with_user_has_perm(Request $request, $user_id)
    {
        $permissions = Permission::leftJoin('model_has_permissions  AS r', function ($join) use ($user_id) {
            $join->on('permissions.id', '=', 'r.permission_id')
                ->where('r.model_id', '=', $user_id);
        })->selectRaw('permissions.* , IF (r.permission_id > 0, 1, 0) AS status')->orderBy('permissions.id', 'asc')->get();

        return response()->json(['status' => true, 'data' => $permissions]);
    }


    public function role_with_user_has_role(Request $request, $user_id)
    {
        $roles = Role::leftJoin('model_has_roles  AS r', function ($join) use ($user_id) {
            $join->on('roles.id', '=', 'r.role_id')
                ->where('r.model_id', '=', $user_id);
        })->selectRaw('roles.* , IF (r.role_id > 0, 1, 0) AS status')->orderBy('roles.name', 'asc')->get();

        return response()->json(['status' => true, 'data' => $roles]);
    }



    public function attach_permission_to_role(Request $request, $role_id)
    {
        $user =  Auth::user();
        $user_info =  "{$user->lname} {$user->fname}  ({$user->email}, {$user->userid}, UserType: {$user->user_type->user_type_name})";
        $role = Role::findById($role_id);

        $postData = [];

        //loop through permission to get true status
        foreach ($request->all() as $key => $perm) {
            if ($perm['status'] == true) {
                array_push($postData, $perm['name']);
            }
        }
        $role->syncPermissions($postData);

        activity()
            ->performedOn($role)
            ->withProperties([
                'Role' => $role->name,
                'permissions' => $postData,
                'attached_by' => Auth::user()->lname . ' ' . Auth::user()->fname
            ])
            ->log('Permissions attached to role');


        $msg = [
            'subject' => 'Permission Attached To Role',
            'body' => $user_info . '  attached some set of permissions to Role ( ' . $role->name . ' ) :',
            'permissions' => $postData,
            'type' => 'attach_perm_to_role'


        ];
        $this->sendRoleMail($msg);


        return response()->json(['status' => true, 'data' => $role]);
    }



    public function attach_permission_to_user(Request $request, $user_id)
    {
        $user = User::where('id', $user_id)->first();
        $auth_user =  Auth::user();
        $user_info =  "{$user->lname} {$user->fname} {$user->mname}  ({$user->email}, {$user->userid}, UserType: {$user->user_type->user_type_name})";
        $auth_user_info =  "{$auth_user->lname} {$auth_user->fname}  ({$auth_user->email}, {$auth_user->userid}, UserType: {$auth_user->user_type->user_type_name})";

        $postData = [];

        //loop through permission to get true status
        foreach ($request->all() as $key => $perm) {
            if ($perm['status'] == true) {
                array_push($postData, $perm['name']);
            }
        }
        $user->syncPermissions($postData);

        activity()
            ->performedOn($user)
            ->withProperties([
                'User' => $user->lname . ' ' . $user->fname . ' ' . $user->mname,
                'permissions' => $postData,
                'attached_by' => Auth::user()->lname . ' ' . Auth::user()->fname
            ])
            ->log('Permissions attached to user');

        $msg = [
            'subject' => 'Permission Attached To User',
            'body' => $auth_user_info . ' attached some set of permissions to this user ' . $user_info,
            'permissions' => $postData,
            'type' => 'attach_perm_to_user'


        ];
        $this->sendRoleMail($msg);

        return response()->json(['status' => true, 'data' => $user]);
    }


    public function attach_role_to_user(Request $request, $user_id)
    {
        $user = User::where('id', $user_id)->first();
        $auth_user =  Auth::user();
        $user_info =  "{$user->lname} {$user->fname} {$user->mname} ({$user->email}, {$user->userid}, UserType: {$user->user_type->user_type_name})";
        $auth_user_info =  "{$auth_user->lname} {$auth_user->fname}  ({$auth_user->email}, {$auth_user->userid}, UserType: {$auth_user->user_type->user_type_name})";

        $postData = [];

        //loop through permission to get true status
        foreach ($request->all() as $key => $role) {
            if ($role['status'] == true) {
                array_push($postData, $role['name']);
            }
        }
        $user->syncRoles($postData);

        activity()
            ->performedOn($user)
            ->withProperties([
                'User' => $user->lname . ' ' . $user->fname . ' ' . $user->mname,
                'Role' => $postData,
                'attached_by' => Auth::user()->lname . ' ' . Auth::user()->fname
            ])
            ->log('Role attached to user');

        $msg = [
            'subject' => 'Role Attached To User',
            'body' => $auth_user_info . ' attached some set of roles to this user ' . $user_info,
            'permissions' => $postData,
            'type' => 'attach_role_to_user'


        ];
        $this->sendRoleMail($msg);

        return response()->json(['status' => true, 'data' => $user]);
    }


    public function get_role_permissions(Request $request, $role_id)
    {
        $role = Role::findById($role_id);
        return response()->json(['status' => true, 'data' => $role->permissions]);
    }


    public function get_paginated_user(Request $request)
    {
        $users = User::with('roles');

        // check if filters are being selected 
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.user_type'))) {
                $users->where('user_type_id', $request->input('filters.user_type'));
            }

            if (!is_null($request->input('filters.search'))) {

                $users->where(function ($query) use ($request) {
                    $query->orwhere('lname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('fname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('mname', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('filters.search') . '%')
                        ->orWhere('userid', 'like', '%' . $request->input('filters.search') . '%');
                });
            }
        }

        return response()->json(['status' => true, 'data' => $users->paginate(20)]);
    }

    public function position_index(Request $request)
    {
        return Inertia::render('Allocation/Index');
    }

    public function get_position(Request $request)
    {

        $Appointments = Position::all();

        return response()->json(['status' => true, 'data' => $Appointments]);
    }

    public function create_position(Request $request)
    {
        // dd($request);
        // $subSchoolId = Cookie::get('current_sub_school');

        // $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;


        $validatedData = $request->validate([
            'position_name' => 'required',
            // 'abbreviation' => 'required',
            'status' => 'required'
        ]);


        $position = Position::create([
            'position_name' => $request->input('position_name'),
            'status' => $request->input('status'),
        ]);
        // activity()
        //     ->withProperties(['position name' => $request->input('position_name'), 'status' => $request->input('status'),])
        //     ->log('Added an administrative position at '. $subschoolname );

        $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
            " created  " . $request->input('position_name') . " Position";

        // dd($messg);
        activity()->log($messg);

        return response()->json(['status' => true, 'data' => $position]);
    }

    public function edit_position(Request $request)
    {

        $position = Position::where('id', $request->input('id'))->first();
        $position_name = $position->position_name;

        $validatedData = $request->validate([
            'position_name' => 'required',
            'status' => 'required'
        ]);

        $position->update([
            'position_name' => $request->input('position_name'),
            'status' => $request->input('status'),

        ]);

        $messg = auth()->user()->fname . " " . auth()->user()->mname . " " . auth()->user()->lname .
            " edited Position from " . $position_name . " to " . $request->input('position_name');

        activity()->log($messg);


        return response()->json(['status' => true, 'data' => $position]);
    }
}
