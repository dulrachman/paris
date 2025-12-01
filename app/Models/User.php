<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Panel;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = ['id'];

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
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role_id == 2; // hanya user dengan role_id 1 boleh akses
    }

    public function FerryTransaction()
    {
        return $this->hasMany(FerryTransaction::class);
    }

    public function SindoFerryTransaction()
    {
        return $this->hasMany(SindoFerryTransaction::class);
    }

    public function PbbTransaction()
    {
        return $this->hasMany(PbbTransaction::class);
    }

    public function flightTransactions()
    {
        return $this->hasMany(FlightTransaction::class);
    }

    public function trainTransaction()
    {
        return $this->hasMany(TrainTransaction::class);
    }
    public function bpjskesTransaction()
    {
        return $this->hasMany(BpjskesTransaction::class);
    }

    public function telkomTransaction()
    {
        return $this->hasMany(TelkomTransaction::class);
    }

    public function megaFinanceTransaction()
    {
        return $this->hasMany(MegaFinanceTransaction::class);
    }
    public function megaCentralFinanceTransaction()
    {
        return $this->hasMany(MegaCentralFinanceTransaction::class);
    }
    public function megaAutoFinanceTransaction()
    {
        return $this->hasMany(MegaAutoFinanceTransaction::class);
    }

    public function PdamTransaction()
    {
        return $this->hasMany(PdamTransaction::class);
    }

    public function PgnTransaction()
    {
        return $this->hasMany(PgnTransaction::class, 'user_id');
    }
    public function TopUpTransaction()
    {
        return $this->hasMany(TopUpTransaction::class, 'user_id');
    }
    public function pulsaInternetTransaction()
    {
        return $this->hasMany(PulsaInternetTransaction::class, 'user_id');
    }
    public function plnnontaglistTransaction()
    {
        return $this->hasMany(PlnNonTagihanListrik::class, 'user_id');
    }
    public function plnPascabayarTransaction()
    {
        return $this->hasMany(PlnPascabayar::class, 'user_id');
    }
    public function plnPrepaidTransaction()
    {
        return $this->hasMany(PlnPrepaid::class, 'user_id');
    }
    public function TvTransaction()
    {
        return $this->hasMany(TvTransaction::class, 'user_id');
    }
}
