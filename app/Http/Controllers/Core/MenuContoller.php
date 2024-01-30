<?php

namespace App\Http\Controllers\Core;

use App\Models\Module;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class MenuContoller extends Controller
{
    public function menu(Request $request)
    {
        ////get user
        $user = Auth::user();

        $menus = Package::with('modules')->get();
        $menuArray = [
            [
                'header' => true,
                'title' => "Module Navigation"
            ]
        ];

        // Loop through the package and store the name of each package
        foreach ($menus as $key => $menu) {
            $array = [
                'title' => $menu->pac_name,
                'icon' => $menu->pac_icon,
                'child' => []
            ];

            // Loop through the modules in the present package
            foreach ($menu->modules as $key => $module) {

                // If the array link is null then it has a child, create a child array for it and push the value to the array else just push only the module data
                if ($module->parent_id == null && $module->mod_links != null) {

                    // Check if the user has permission to acesss module
                    if ($user->can(json_decode($module->mod_links, true)['permission']) && $module->is_sidebar == 'yes') {
                        $childArr = [
                            'title' => $module->mod_name,
                            'to' => json_decode($module->mod_links, true)['link'],
                        ];

                        array_push($array['child'], $childArr);
                    }
                } else {
                    $modArr = [
                        'title' => $module->mod_name,
                        'child' => []
                    ];

                    /**************
                     * get all modules from the database with the parent ID of current module
                     */
                    $mod = Module::where('parent_id', $module->id)->where('mod_status', 'active')->get();

                    foreach ($mod as $key => $m) {
                        //    Check if the user has permission to acesss child module and push the child module into its parent module
                        if ($user->can(json_decode($m->mod_links, true)['permission']) && $m->is_sidebar == 'yes') {
                            $childArr = [
                                'title' => $m->mod_name,
                                'to' => json_decode($m->mod_links, true)['link'],
                            ];
                            array_push($modArr['child'], $childArr);
                        }
                    }

                    /*******************
                     * Check if the if the module has any child, if no remove the module, if yes push it to the package
                     */
                    if (empty($modArr['child'])) {
                        unset($modArr);
                    } else {
                        array_push($array['child'], $modArr);
                    }
                }
            }
            /*******************
             * Push the package array with its modules into the empty declered (package) only if it has one or more child
             */
            if (empty($array['child'])) {
                unset($array);
            } else {
                array_push($menuArray, $array);
            }
        }
        return response()->json(['status' => true, 'data' => $menuArray]);
    }

    public function menu1(Request $request)
    {
        $admin_menu = [
            [
                'header' => true,
                'title' => 'Admin Menu',
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'Dashboard',
                'to' => '/core/users/index',
            ],
            [
                'icon' => 'pe-7s-users',
                'title' => 'Central I.S',
                'child' => [
                    [
                        'title' => 'School Calendar',
                        'to' => '/core/structure/calendar',
                    ],
                    [
                        'title' => 'School Manager ',
                        'to' => '/core/structure/school',
                    ],
                    [
                        'title' => 'Subject Manager',
                        'to' => '/core/structure/subjects',
                    ],
                    [
                        'title' => 'Roles & Permission',
                        'to' => '/core/acl/',
                    ],
                ],
            ],
            [
                'icon' => 'pe-7s-user',
                'title' => 'User Manager',
                'child' => [
                    [
                        'to' => '/core/users/teachers',
                        'title' => 'Teachers',
                    ],
                    [
                        'to' => '/core/users/students',
                        'title' => 'Students',
                    ],
                    [
                        'to' => '/core/users/',
                        'title' => 'MoE Staff',
                    ],
                ],
            ],
            [
                'icon' => 'pe-7s-note2',
                'title' => 'Result',
                'child' => [
                    [
                        'to' => '/result/admin/setup/',
                        'title' => 'Setup',
                    ],
                    [
                        'to' => '/result/admin/uploads/',
                        'title' => 'Upload Scores',
                    ],
                    [
                        'to' => '/result/admin/broadsheet2/',
                        'title' => 'Broadsheet',
                    ],
                ],
            ],
            [
                'icon' => 'pe-7s-note2',
                'title' => 'My Result',
                'to' => '/result/reportsheet',
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'Class Registration',
                'to' => '/core/structure/registration',
            ],
        ];


        $teacher_menu = [
            [
                'header' => true,
                'title' => 'School Admin Menu',
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'Dashboard',
                'to' => '/core/users/index',
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'School/Class Manager',
                'to' => "/core/structure/school/1/manage_class",
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'Class Registration',
                'to' => '/core/structure/registration',
            ],
            [
                'icon' => 'pe-7s-date',
                'title' => 'Users Manager',
                'child' => [
                    [
                        'title' => 'Manage Teacher',
                        'to' => '/core/users/teachers',
                    ],
                    [
                        'title' => 'Manage Student',
                        'to' => '/core/users/students',
                    ],
                    [
                        'title' => 'Update Parent',
                        'to' => '/core/users/parent',
                    ],
                ]
            ],
            [
                'icon' => 'pe-7s-note2',
                'title' => 'Result',
                'child' => [
                    [
                        'to' => '/result/admin/uploads/',
                        'title' => 'Upload Scores',
                    ],
                    [
                        'to' => '/result/admin/broadsheet/',
                        'title' => 'Broadsheet',
                    ],
                ],
            ],
        ];

        $student_menu = [
            [
                'header' => true,
                'title' => 'Student Menu',
            ],
            [
                'icon' => 'pe-7s-rocket',
                'title' => 'Dashboard',
                'to' => '/core/users/index',
            ],
            [
                'icon' => 'pe-7s-note2',
                'title' => 'My Result',
                'to' => '/result/reportsheet',
            ]
        ];

        if (in_array($request->user()->user_type_id, [1])) {
            $menu = $admin_menu;
        }

        if (in_array($request->user()->user_type_id, [2, 3])) {
            $menu = $teacher_menu;
        }

        if (in_array($request->user()->user_type_id, [4])) {
            $menu = $teacher_menu;
        }
        return response()->json(['status' => true, 'data' => $menu]);
    }
}
