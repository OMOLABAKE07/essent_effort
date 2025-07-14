<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Applicant;
use App\Models\Appointment;
use App\Models\Bece;
use App\Models\ClassTeacher;
use App\Models\GuardianWard;
use App\Models\Registration;
use App\Models\SessionTerm;
use App\Models\StateLga;
use App\Models\SubjectTeacher;
use App\Models\Teacher;
use App\Models\TeacherQualification;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class ProfileController extends Controller
{
    function index(Request $request, $user_id = null)
    {

        $user = User::with(['lga', 'student', 'ministry_staff']);
        $user->with('teacher', function ($q) {
            $q->with(['employment_status', 'teacher_specialization', 'teachers_grade', 'teachers_major_subject', 'teachers_minor_subject', 'teachers_qualification']);
        });

        if (!is_null($user_id)) {
            $user->where('id', $user_id);
        } else {
            $user->where('id', $request->user()->id);
        }
        $data = $user->first();
        $loggedInUser = auth()->user()->id;

        // dd($data);

        if ($data->user_type->user_type_name == "Student") {
            $active_session = getActiveSessionTerm();
            $school_principal = Appointment::where([
                'school_id' => $data->student->school_id,
                'session_term_id' => $active_session->id,
                'status' => 'active'
            ])->with('user')->first();
            // dd($school_principal);

            $data->active_session = $active_session;
            $student_classes = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                ->join('schools', 'registrations.school_id', 'schools.id')
                ->leftJoin('teachers as school_admin', function ($query) {
                    $query->on('registrations.school_id', 'school_admin.school_id');
                    $query->where('school_admin.is_school_admin', 'yes');
                })
                // ->leftJoin('teachers as class_teacher', function($query){
                //     $query->on('registrations.school_id', 'class_teacher.school_id');
                //     $query->join('users as class_teacher_users', 'class_teacher_users.id', 'class_teacher.user_id');

                //     $query->join('class_teachers','class_teachers.user_id', 'class_teacher.user_id');
                //     $query->join('class_schools as teacher_class_school','teacher_class_school.id', 'class_teachers.class_school_id');
                //     $query->join('class_descriptions as teacher_class_desc','teacher_class_desc.id', 'teacher_class_school.class_description_id');
                //     $query->join('class_programmes as teacher_class_programme','teacher_class_programme.id', 'teacher_class_desc.class_programme_id');
                //     $query->where([
                //         'teacher_class_school.school_id' =>'class_teacher.school_id',
                //         // 'teacher_class_programme.classes_id' =>'classes.id',
                //         // 'teacher_class_programme.programme_id' =>'programmes.id',
                //     ]);

                // })
                ->leftJoin('users as user_school_admin', 'user_school_admin.id', 'school_admin.user_id')
                ->join('school_types', 'schools.school_type_id', 'school_types.id')
                ->join('state_lgas', 'schools.state_lga_id', 'state_lgas.id')
                ->join('class_descriptions as cd',  'cs.class_description_id', 'cd.id')
                ->join('class_programmes as cp', 'cd.class_programme_id', 'cp.id')
                ->join('classes', 'cp.classes_id', 'classes.id')
                ->join('programmes', 'cp.programme_id', 'programmes.id')
                ->join('divisions', 'classes.division_id', 'divisions.id')
                ->join('session_terms', 'registrations.session_term_id', 'session_terms.id')
                ->join('sessions', 'session_terms.session_id', 'sessions.id')
                ->join('terms', 'session_terms.term_id', 'terms.id')
                ->selectRaw(
                    'cd.name as desc_name, programmes.name as programme_name,programmes.id as programme_id,
                                    schools.school_name,schools.id as school_id, schools.school_email, schools.school_code,school_types.type,
                                    schools.school_logo,state_lgas.lganame, classes.name as class_name,classes.id as class_id,
                                    sessions.session_name, terms.term_name, user_school_admin.fname as school_admin_fname,
                                     user_school_admin.mname as school_admin_mname, user_school_admin.lname as school_admin_lname,
                                     user_school_admin.id as school_admin_id'
                )
                ->where([
                    'registrations.user_id' => $data->id
                ])->orderBy('registrations.id', 'DESC')->paginate(40);

            foreach ($student_classes as $key => $value) {
                $class_teacher = ClassTeacher::with('user')->join('class_schools as teacher_class_school', 'teacher_class_school.id', 'class_teachers.class_school_id')
                    ->join('class_descriptions as teacher_class_desc', 'teacher_class_desc.id', 'teacher_class_school.class_description_id')
                    ->join('class_programmes as teacher_class_programme', 'teacher_class_programme.id', 'teacher_class_desc.class_programme_id')
                    ->where([
                        'teacher_class_school.school_id' => $value['school_id'],
                        'teacher_class_programme.classes_id' => $value['class_id'],
                        'teacher_class_programme.programme_id' => $value['programme_id'],
                        'teacher_class_desc.name' => $value['desc_name'],
                        'class_teachers.status' => 'active',
                    ])->select('class_teachers.*')->first();

                $value["class_teacher"] = $class_teacher;
            }

            $student_parent = GuardianWard::join('users', 'guardian_wards.guardian_ward_user_id', 'users.id')
                ->select('users.*')
                ->where('guardian_wards.student_ward_user_id', $data->id)->get();

            if (!is_null($student_parent)) {
                $data->attached_parents = $student_parent;
            }

            if (!is_null($student_classes)) {
                $data->classes = $student_classes;
            }

            $data->principal_info = $school_principal;
        } else if ($data->user_type->user_type_name == "Parent") {
            $parent_student = GuardianWard::join('users', 'guardian_wards.student_ward_user_id', 'users.id')
                ->select('users.*')
                ->where('guardian_wards.guardian_ward_user_id', $data->id)->get();

            if (!is_null($parent_student)) {
                $data->attached_students = $parent_student;
            }
        } else if ($data->user_type->user_type_name == "Teachers") {
            $loggedInUser = auth()->user()->id;
            $teachersHistory = SubjectTeacher::join('subjects', 'subjects.id', 'subject_teachers.subject_id')
                ->join('session_terms', 'session_terms.id', 'subject_teachers.session_term_id')
                ->join('sessions', 'sessions.id', 'session_terms.session_id')
                ->join('divisions', 'divisions.id', 'subjects.division_id')
                ->join('class_schools', 'class_schools.id', 'subject_teachers.class_school_id')
                ->join('schools', 'schools.id', 'class_schools.school_id')
                ->join('class_descriptions', 'class_descriptions.id', 'class_schools.class_description_id')
                ->join('class_programmes', 'class_programmes.id', 'class_descriptions.class_programme_id')
                ->join('programmes', 'programmes.id', 'class_programmes.programme_id')
                ->join('classes', 'classes.id', 'class_programmes.classes_id')
                ->join('divisions as class_divisions', 'class_divisions.id', 'classes.division_id')
                ->selectRaw('subject_teachers.*, sessions.session_name')
                ->where(['subject_teachers.user_id' => $loggedInUser])->get();

            // dd($teachersHistory);
            $data->attached_teacher = $teachersHistory;
        }

        return inertia('Auth/Profile/Index', ['user_data' => $data]);
    }

    public function change_img(Request $request)
    {
        switch ($request->type) {
            case 'Ministry Staff':
                $img = explode("/", $request->prev_img);
                $image_src = end($img);
                $destination = storage_path('app/public/avatars/ministry_staff/' . $image_src);

                if (is_file($destination)) {

                    Storage::delete($destination);
                }

                $user = User::where('id', $request->id)->first();
                $user->image = uploadAvater($request->image, 'avatars/ministry_staff/', $user->id);
                $user->save();
                break;
            case 'Teachers':
                $img = explode("/", $request->prev_img);
                $image_src = end($img);
                $destination = storage_path('app/public/avatars/teachers/' . $image_src);

                if (is_file($destination)) {

                    Storage::delete($destination);
                }

                $user = User::where('id', $request->id)->first();
                $user->image = uploadAvater($request->image, 'avatars/teachers/', $user->id);
                $user->save();
                break;
            case 'Student':
                $img = explode("/", $request->prev_img);
                $image_src = end($img);
                $destination = storage_path('app/public/avatars/students/' . $image_src);

                if (is_file($destination)) {

                    Storage::delete($destination);
                }
                DB::transaction(function () use ($request) {
                    $user = User::where('id', $request->id)->first();
                    $user->image = uploadAvater($request->image, 'avatars/students/', $user->id);
                    $user->save();
                    // dd($user);

                    $bece = Bece::where('learner_id', $user->userid)->first();
                    if ($bece) {
                        $bece->fname = $user->fname;
                        $bece->lname = $user->lname;
                        $bece->mname = $user->mname;
                        $bece->gender = $user->sex;
                        $bece->dob = $user->dob;
                        $bece->image = $user->image;
                        $bece->address = $user->address;
                        $bece->lga_id = $user->lga_id;
                        $bece->save();
                    }
                });

                break;
            default:
                # code...
                break;
        }

        return response()->json(['status' => true, 'data' => 'Profile updated successfully']);
    }


    public function upload_signature(Request $request)
    {

        $user = User::where('id', $request->id)->first();
        $user->signature = uploadAvater($request->image, 'signatures/upload/', $user->id, true);
        $user->save();

        return response()->json(['status' => true, 'data' => 'Signature uploaded successfully']);
    }



    //update user profile
    public function updateUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,'.$request->user()->id,
			'phone' => 'required|string|unique:users,phone,'.$request->user()->id,
        ]);
        // dd ($request->all());
        // $user = User::where('id', $request->input('id'))->first();

        // $user->update([
        //     'fname' => $request->input('fname'),
        //     'lname' => $request->input('lname'),
        //     'mname' => $request->input('mname'),
        //     'email' => $request->input('email'),
        //     'phone' => $request->input('phone'),
        //     'sex' => $request->input('sex'),
        //     'lga_id' => $request->input('lga_id'),
        //     'dob' => $request->input('dob'),
        //     'address' => $request->input('address'),
        // ]);
        
        try {
            $user = User::where('id', $request->id)->first();

            $user->fname = $request->input('fname');
            $user->lname = $request->input('lname');
            $user->mname = $request->input('mname');
            $user->sex = $request->input('sex');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            $user->dob = $request->input('dob');
            $user->address = $request->input('address');
            $user->religion = $request->input('religion');
            if ($request->input('lga_id')) {
    
                $user->lga_id = $request->input('lga_id');
            }
    
            if($user->user_type_id == 7) {
                if($user->isDirty('email') || is_null($user->updated_teach)) {
                    $user->email_verified_at = NULL;
                }
                $user->updated_teach = 1;
            }
    
            $user->save();
            
            if($user->user_type_id != 7) {
                $teacher = Teacher::where('user_id', $request->id)->first();
        
                $teacher->type = $request->teacher['type'];
                $teacher->date_of_first_appointment = $request->teacher['date_of_first_appointment'];
                if ($request->employment_status_id != "null") {
                    // dd($request->employment_status_id);
                    $teacher->employment_status_id = $request->teacher['employment_status_id'];
                }
                if ($request->specialization_id != "null") {
        
                    $teacher->specialization_id = $request->teacher['specialization_id'];
                }
                if ($request->grade_id != "null") {
        
                    $teacher->grade_id = $request->teacher['grade_id'];
                }
                if ($request->teacher['major_subject_id'] != "null") {
        
                    $teacher->major_subject_id = $request->teacher['major_subject_id'];
                }
                if ($request->teacher['minor_subject_id'] != "null") {
        
                    $teacher->minor_subject_id = $request->teacher['minor_subject_id'];
                }
                $teacher->date_posted_to_school = $request->teacher['date_posted_to_school'];
                $teacher->save();
        
                TeacherQualification::where('user_id', $request->id)->delete();
                $qualifications = json_decode($request->qualifications);
                foreach ($qualifications as $qualification) {
                    TeacherQualification::create([
                        'user_id' => $request->id,
                        'qualification_id' => $qualification->qualification,
                        'year' => $qualification->qualification_date,
                        'is_highest' => $qualification->is_highest ? 'yes' : 'no'
                    ]);
                }
            }


            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
        
    }

    /**
     * Change password method
     */
    public function change_password(Request $request)
    {

        $user = User::where('id', $request->input('id'))->first();
        $hashedPassword = $user->password;


        $request->validate([
            'oldpassword' => ['required'],
            'password' => ['required'],
            'confirm' => ['required'],
        ]);

        if (Hash::check($request->oldpassword, $hashedPassword) && $request->confirm == $request->password) {
            $response = [];
            $user->update([
                'password' => bcrypt($request->password),
            ]);
            array_push($response, ['success' => 'Password changed successfully']);

            return response()->json($response, 280);
        } else {
            $password_error = [];
            if ($request->confirm != $request->password) {
                array_push($password_error, ['error' => 'New password does not match!']);
            }
            if (Hash::check($request->oldpassword, $hashedPassword) == false) {
                array_push($password_error, ['error' => 'You entered an incorrect old password']);
            }
            return response()->json($password_error, 250);
        }

        // if ($request->confirm_new_password != $request->new_password) {
        //     //dd('password does not match');
        //     return Redirect::route('app.profile', $user->id)->with('error', 'New password does not match!');
        // } elseif (Hash::check($request->current_password, $hashedPassword)) {
        //     $user->update([
        //         'password' => bcrypt($request->new_password),
        //     ]);
        //     //return Redirect::route('app.profile', $user->id)->with('success', 'Password changed successfully');
        // } else {
        //     return Redirect::route('app.profile', $user->id)->with('error', 'You entered an incorrect old password');
        // }
    }

    /**
     * Reset Password
     */
    public function reset_password(Request $request)
    {
        $user = User::where('id', $request->input('id'))->update([
            'password' => Hash::make('12345678'),
            'email_verified_at' => Carbon::now()
        ]);

        return response()->json(['status' => true, 'message' => "Password successfully changed"]);
    }
    /**
     *
     */
    public function change_image(Request $request)
    {

        ///find user
        $user = User::where('id', $request->input('id'))->first();
        $dir = 'user/' . 'logo/';

        ////////calling the upload image function
        $result = avatarUpload($request->img, $user, $dir);

        ////check if upload image was successful
        if ($result['status'] == true) {
            ////update profile image
            $user->update(['image' => tenant_asset($dir . $result['imgName'])]);


            return $user;
        }
    }

    public function registerAgent(Request $request)
    {
        $guardian = '';
        $user = '';
        $request->validate([
            'lname' => 'required',
            'fname' => 'required',
            'mname' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ]);
        $path = 'avatars/agent/';

        DB::transaction(function () use ($request, $path, $guardian, $user) {
            $user = User::create([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'mname' => $request->mname,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'user_type_id' => 6,
            ]);
            $user->image =   "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
            $user->save();

            // attach role agent to created agent
            $roles = Role::where('name', 'agent')->first();
            $user->roles()->attach($roles);

            Auth::loginUsingId($user->id);
        });
        return true;
    }

    public function apply()
    {
        return Inertia::render('/Auth/apply');
    }


    public function getSubjectAllocation(Request $request)
    {
        $s = SubjectTeacher::with(['user', 'subject', 'sessionTerm', 'programme', 'classSchool'])->where('session_term_id', '19')->limit('10')->get();

        return $s;
        // dd($request->all());
    }
}
