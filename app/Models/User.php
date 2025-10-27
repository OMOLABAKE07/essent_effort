<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Spatie\Permission\Models\Role;

use Spatie\Permission\Traits\HasRoles;

use Illuminate\Notifications\Notifiable;

use Spatie\Activitylog\Traits\CausesActivity;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Rennokki\QueryCache\Traits\QueryCacheable;
use Illuminate\Database\Eloquent\Casts\Attribute;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Http;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, CausesActivity;


    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';

    protected $with = ['user_type', 'lga', 'teacher', 'ogun_teaches', 'teach_qualification', 'centre'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'userid',
        'fname',
        'lname',
        'mname',
        'email',
        'phone',
        'sex',
        'dob',
        'image',
        'address',
        'lga_id',
        'password',
        'google2fa_secret',
        'google2fa_enable',
        'google2fa_verified',
        'user_type_id',
        'email_verified_at',
        'duplicate_status',
        'user_school_category'
    ];


    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    // protected $appends = ['full_name'];


    // protected function fullName(): Attribute
    // {
    //     return Attribute::set(
    //         set: fn () => $this->lname . " " . $this->fname . " " . $this->mname . " "
    //     );
    // }

    /**
     * Set the user's last name.
     *
     * @param  string  $value
     * @return void
     */
    public function setLnameAttribute($value)
    {
        $this->attributes['lname'] = strtoupper($value);
    }

    /**
     * Set the user's user ID.
     *
     * @param  string  $value
     * @return void
     */
    public function setUserIdAttribute($value)
    {
        $this->attributes['userid'] = strtoupper($value);
    }


    /**
     * Set the user's first name.
     *
     * @param  string  $value
     * @return void
     */
    public function setFnameAttribute($value)
    {
        $this->attributes['fname'] = ucfirst(strtolower($value));
    }


    /**
     * Set the user's first name.
     *
     * @param  string  $value
     * @return void
     */

    public function setMnameAttribute($value)
    {
        $this->attributes['mname'] = ucfirst(strtolower($value));
    }


    /**
     * Set the user's email.
     *
     * @param  string  $value
     * @return void
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    /**
     * Set the user's password.
     *
     * @param  string  $value
     * @return void
     */
    // public function setPasswordAttribute($value)
    // {
    //     $this->attributes['password'] = strtolower($value);
    // }

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];



    /**
     * Get the post that owns the comment.
     */
    public function lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'lga_id', 'id');
    }


    /**
     * Get the post that owns the comment.
     */
    public function user_type(): BelongsTo
    {
        return $this->belongsTo(UserType::class, 'user_type_id', 'id');
    }


    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id', 'id');
    }


    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'id', 'user_id');
    }

    public function studentPlacement(): HasOne
    {
        return $this->hasOne(ScreeningTestApplicantPlacement::class, 'user_id', 'id');
    }

    public function screeningTestApplicantPlacement(): HasOne
    {
        return $this->hasOne(ScreeningTestApplicantPlacement::class, 'user_id', 'id');
    }

    public function beceStudentPlacement(): HasOne
    {
        return $this->hasOne(StudentBecePlacement::class, 'user_id', 'id');
    }

    public function registration(): HasMany
    {
        return $this->hasMany(Registration::class, 'user_id', 'id');
    }

    public function guardian(): HasOne
    {
        return $this->hasOne(Guardian::class);
    }

    public function userGuardian(): HasOne
    {
        return $this->hasOne(GuardianWard::class, 'student_ward_user_id', 'id');
    }



    public function ministry_staff(): HasOne
    {
        return $this->hasOne(MinistryStaff::class, 'user_id', 'id');
    }


    public function class_teachers(): HasMany
    {
        return $this->hasMany(ClassTeacher::class, 'user_id', 'id');
    }

    public function teach_qualification(): HasOne
    {
        return $this->hasOne(TeachQualification::class, 'user_id', 'id');
    }

    public function ogun_teaches(): HasMany
    {
        return $this->hasMany(OgunTeach::class, 'user_id', 'id');
    }

    public function centre(): HasOne
    {
        return $this->hasOne(TeachScreeningCentre::class, 'user_id', 'id');
    }

    public function setGoogle2faSecretAttribute($value)
    {
        $this->attributes['google2fa_secret'] = encrypt($value);
    }


    /**
     * Decrypt the user's google_2fa secret.
     *
     * @param  string  $value
     * @return string
     */
    public function getGoogle2faSecretAttribute($value)
    {
        return decrypt($value);
    }



    public static function update_v2_user_table($user)
    {
        try {
            Http::acceptJson()->post(config('services.V2_BASE_URL') . 'ogsera/update_v2_user', [
                'data' => $user
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->id = Uuid::uuid4();
        });

        static::created(function ($user) {
            // if($user->email){
            //      event(new Registered($user));
            // }
            // event(new UserCreated($instance));
            // $instance->assignRole('user');
            if ($user->user_type_id != 7) {
                $roles = Role::where('name', 'user')->first();
                $user->roles()->attach($roles);
            }
            // self::update_v2_user_table($user);
        });

        static::updated(function ($user) {
            if ($user->user_type_id == 4  && !is_null($user->userid) && $user->userid != '' && 1 == 2) {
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
                $applicant = Applicant::where('learner_id', $user->userid)->first();
                if ($applicant) {
                    $applicant->fname = $user->fname;
                    $applicant->lname = $user->lname;
                    $applicant->mname = $user->mname;
                    $applicant->gender = $user->sex;
                    $applicant->dob = $user->dob;
                    $applicant->image = $user->image;
                    $applicant->address = $user->address;
                    $applicant->lga_id = $user->lga_id;
                    $applicant->save();
                }
            }
            // self::update_v2_user_table($user);
        });
    }
}
