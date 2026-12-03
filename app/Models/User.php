<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'datadiri';
    protected $primaryKey = 'id_anggota';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'status',
        'level',
        'tanggaldaftar',
        'klaster',
        'pejabat',
        'md',
        'email_verified_at',
        'activation_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function member()
    {
        return $this->hasOne(Member::class, 'username', 'username');
    }

    public function isAdmin(): bool
    {
        return $this->level === 'admin';
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    public function isKoordinatorKlaster(): bool
    {
        return !empty($this->klaster) && $this->klaster !== '';
    }

    public function isBendahara(): bool
    {
        return !empty($this->pejabat) && strtolower($this->pejabat) === 'bendahara';
    }

    public function isSDM(): bool
    {
        return !empty($this->pejabat) && strtolower($this->pejabat) === 'sdm';
    }

    public function isMedia(): bool
    {
        return !empty($this->pejabat) && strtolower($this->pejabat) === 'media';
    }

    public function isSekretaris(): bool
    {
        return !empty($this->pejabat) && strtolower($this->pejabat) === 'sekretaris';
    }
}
