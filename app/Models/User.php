<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Passport\HasApiTokens;
use App\Models\Ciudad;
use App\Models\Muro;
use App\Models\Seguidor;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasRoles,  HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];
    protected $guarded = [];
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
        'is_active' => 'boolean',
    ];

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Verificar si el usuario es admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Verificar si el usuario es supervisor
     */
    public function isSupervisor()
    {
        return $this->role === 'supervisor';
    }

    /**
     * Verificar si el usuario es conductor
     */
    public function isConductor()
    {
        return $this->role === 'conductor';
    }

    /**
     * Verificar si el usuario tiene permisos administrativos
     */
    public function canAccess($section)
    {
        $permissions = [
            'admin' => ['usuarios', 'reportes', 'configuracion', 'vehiculos', 'rutas', 'monitoreo'],
            'supervisor' => ['reportes', 'vehiculos', 'rutas', 'monitoreo'],
            'conductor' => ['vehiculos', 'rutas'],
            'usuario' => []
        ];

        return in_array($section, $permissions[$this->role] ?? []);
    }

    public function ciudad(){
        return $this->belongsTo(Ciudad::class);
    }

    public function muros(){
        return $this->hasMany(Muro::class);
    }

    public function seguidores(){
        return $this->hasMany(Seguidor::class);
    }

    //recuperar imagen de la BD
    public function adminlte_image(){
        return 'https://picsum.photos/300/300';
    }

    //recuperar el Rol del usuario logeado
    public function adminlte_desc(){
        return "Administrador";
    }

    // para tener icono de perfil
    public function adminlte_profile_url()
    {
        return 'profile/username';
    }
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id');
    }

}
