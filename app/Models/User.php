<?php

namespace App\Models;

use App\Enums\UserLevelEnum;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model Data.
 *
 * @property int                                                                                                           $id
 * @property \Illuminate\Support\Carbon|null                                                                               $created_at
 * @property \Illuminate\Support\Carbon|null                                                                               $updated_at
 * @property string|null                                                                                                   $username
 * @property string                                                                                                        $email
 * @property string                                                                                                        $password
 * @property \Illuminate\Support\Carbon|null                                                                               $email_verified_at
 * @property string|null                                                                                                   $remember_token
 * @property string                                                                                                        $name
 * @property string|null                                                                                                   $phone
 * @property string|null                                                                                                   $avatar
 * @property string|null                                                                                                   $pbirth
 * @property string|null                                                                                                   $dbirth
 * @property string|null                                                                                                   $nic
 * @property string|null                                                                                                   $nic_photo
 * @property \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property int|null                                                                                                      $notifications_count
 * @property \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission>                           $permissions
 * @property int|null                                                                                                      $permissions_count
 * @property \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>                                 $roles
 * @property int|null                                                                                                      $roles_count
 * @property \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken>                           $tokens
 * @property int|null                                                                                                      $tokens_count
 *
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDbirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherename($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNic($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNicPhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePbirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'phone',
        'avatar',
        'nic_photo',
        'pbirth',
        'dbirth',
        'password',
        'last_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get user role instance.
     *
     * @return UserLevelEnum
     */
    public function getUserRoleInstance()
    {
        $roles = $this->getRoleNames();
        $roleName = !empty($roles) && isset($roles[0]) ? $roles[0] : null;

        return $roleName ? UserLevelEnum::from($roleName) : UserLevelEnum::USER;
    }

    /**
     * Getting user status.
     *
     * @return array
     */
    public function getUserStatusInstance()
    {
        $label = ['Aktif', 'Nonaktif'];
        $color = ['success', 'danger'];

        return [
            'label' => $label[$this->getAttribute('banned')],
            'color' => $color[$this->getAttribute('banned')],
        ];
    }

    /**
     * Getting user store.
     *
     * @return HasOne
     */
    public function store()
    {
        return $this->hasOne(UserStore::class);
    }

    public function getAvatar(): string
    {
        if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/'.$this->avatar);
        }

        // fallback: avatar inisial nama
        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=random';
    }
}
